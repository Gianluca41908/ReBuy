
document.addEventListener('DOMContentLoaded', function () {
    const ui = document.getElementById('reg-log');
    const hidLogin = document.getElementById('reg-log-hidden-login');
    const hidRegister = document.getElementById('reg-log-hidden-register');

    const sync = () => {
        const val = ui.checked ? '1' : '0';
        if (hidLogin) hidLogin.value = val;
        if (hidRegister) hidRegister.value = val;
    };


    sync();


    ui.addEventListener('change', sync);
});

