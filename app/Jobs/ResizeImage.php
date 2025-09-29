<?php

namespace App\Jobs;

use Spatie\Image\Image;
use Spatie\Image\Enums\Fit;
use Spatie\Image\Enums\Unit;
use Spatie\Image\Manipulations;
use Google\Cloud\Vision\V1\Position;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;

class ResizeImage implements ShouldQueue
{
    use Queueable;

    private $w, $h, $fileName, $path;

    public function __construct($filePath, $w, $h)
    {
        $this->path = dirname($filePath);
        $this->fileName = basename($filePath);
        $this->w = $w;
        $this->h = $h;
    }

    public function handle(): void
    {
        $w = $this->w;
        $h = $this->h;

        $srcPath  = storage_path("app/public/{$this->path}/{$this->fileName}");
        $destPath = storage_path("app/public/{$this->path}/crop_{$w}x{$h}_{$this->fileName}");
        $wmPath   = base_path('public/media/watermark.png');

        // 1) Calcolo dimensioni watermark per COPRIRE l'intera canvas WxH senza deformazioni (tipo CSS background-size: cover)
        [$wmW, $wmH] = getimagesize($wmPath);
        $wmRatio      = $wmW / max(1, $wmH);
        $targetRatio  = $w / max(1, $h);

        if ($targetRatio > $wmRatio) {
            // Canvas più "larga": allargo il watermark alla larghezza canvas e aumento l'altezza proporzionalmente
            $wmNewWidth  = $w;
            $wmNewHeight = (int) round($w / $wmRatio);
        } else {
            // Canvas più "alta": porto il watermark all'altezza canvas e aumento la larghezza proporzionalmente
            $wmNewHeight = $h;
            $wmNewWidth  = (int) round($h * $wmRatio);
        }

        Image::load($srcPath)
            // 2) FORZA le dimensioni finali dell'immagine
            //    - CONTAIN = nessun ritaglio, riempie con background fino a WxH
            //    - Se preferisci ritagliare, usa FIT_CROP e rimuovi background()
            ->fit(Fit::Contain, $w, $h)
            ->background('ffffff')

            // 3) Applica watermark centrato che COPRE la canvas, senza stretch (verrà tagliato ai bordi se eccede)
            ->watermark(
                $wmPath,
                width: $wmNewWidth,
                height: $wmNewHeight,
                widthUnit: Unit::Pixel,
                heightUnit: Unit::Pixel,
                paddingX: 0,
                paddingY: 0,
            )

            ->save($destPath);
    }
}
