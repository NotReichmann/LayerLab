const translations = {
    en: {
        authLoginEyebrow: 'WELCOME BACK',
        authLoginTitle: 'Sign in to LayerLab',
        authLoginDescription: 'Open your workspace and pick up where you left off.',
        authRegisterEyebrow: 'START MAKING',
        authRegisterTitle: 'Create your account',
        authRegisterDescription: 'Save your workspace and get print quotes for your region.',
        emailLabel: 'Email address',
        passwordLabel: 'Password',
        rememberMe: 'Remember me',
        loginSubmit: 'Sign in',
        noAccount: 'New to LayerLab?',
        registerLink: 'Create an account',
        nameLabel: 'Name',
        passwordHint: 'Use at least 8 characters.',
        passwordConfirmationLabel: 'Confirm password',
        registerSubmit: 'Create account',
        alreadyAccount: 'Already have an account?',
        signIn: 'Sign in',
        authFooter: '/ 3D print studio for curious makers'
    },
    id: {
        authLoginEyebrow: 'SELAMAT DATANG KEMBALI',
        authLoginTitle: 'Masuk ke LayerLab',
        authLoginDescription: 'Buka workspace dan lanjutkan pekerjaan Anda.',
        authRegisterEyebrow: 'MULAI BERKARYA',
        authRegisterTitle: 'Buat akun Anda',
        authRegisterDescription: 'Simpan workspace dan dapatkan estimasi cetak untuk wilayah Anda.',
        emailLabel: 'Alamat email',
        passwordLabel: 'Kata sandi',
        rememberMe: 'Ingat saya',
        loginSubmit: 'Masuk',
        noAccount: 'Baru di LayerLab?',
        registerLink: 'Buat akun',
        nameLabel: 'Nama',
        passwordHint: 'Gunakan minimal 8 karakter.',
        passwordConfirmationLabel: 'Konfirmasi kata sandi',
        registerSubmit: 'Buat akun',
        alreadyAccount: 'Sudah punya akun?',
        signIn: 'Masuk',
        authFooter: '/ studio cetak 3D untuk para maker'
    },
    es: {
        authLoginEyebrow: 'TE DAMOS LA BIENVENIDA',
        authLoginTitle: 'Inicia sesión en LayerLab',
        authLoginDescription: 'Abre tu espacio de trabajo y continúa donde lo dejaste.',
        authRegisterEyebrow: 'EMPIEZA A CREAR',
        authRegisterTitle: 'Crea tu cuenta',
        authRegisterDescription: 'Guarda tu espacio y consulta presupuestos de impresión locales.',
        emailLabel: 'Correo electrónico',
        passwordLabel: 'Contraseña',
        rememberMe: 'Recuérdame',
        loginSubmit: 'Iniciar sesión',
        noAccount: '¿Nuevo en LayerLab?',
        registerLink: 'Crear una cuenta',
        nameLabel: 'Nombre',
        passwordHint: 'Usa al menos 8 caracteres.',
        passwordConfirmationLabel: 'Confirmar contraseña',
        registerSubmit: 'Crear cuenta',
        alreadyAccount: '¿Ya tienes una cuenta?',
        signIn: 'Iniciar sesión',
        authFooter: '/ estudio 3D para creadores curiosos'
    }
};

const languageSelect = document.querySelector('#auth-language-select');

function updateLanguage(language) {
    document.documentElement.lang = language;

    document.querySelectorAll('[data-i18n]').forEach((element) => {
        const translation = translations[language][element.dataset.i18n];
        if (translation) element.textContent = translation;
    });
}

const savedLanguage = localStorage.getItem('layerlab-language');
if (savedLanguage && translations[savedLanguage]) {
    languageSelect.value = savedLanguage;
}

updateLanguage(languageSelect.value);

languageSelect.addEventListener('change', () => {
    localStorage.setItem('layerlab-language', languageSelect.value);
    updateLanguage(languageSelect.value);
});
