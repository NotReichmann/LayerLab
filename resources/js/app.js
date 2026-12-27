import { parseStl, renderStl } from './stl-preview.js';

const config = window.layerLabConfig;
const regionSelect = document.querySelector('#region-select');
const languageSelect = document.querySelector('#language-select');
const quoteModelSelect = document.querySelector('#quote-model');
const customModelName = document.querySelector('#custom-model-name');
const viewportCanvas = document.querySelector('#stl-preview');
const viewportSvg = document.querySelector('.viewport-benchy');
let stlVertices = null;
let importedStlFile = null;
let viewportZoom = 1;
let viewportRotationX = -0.5;
let viewportRotationY = -0.7;
let viewportOrbitX = 0;
let viewportOrbitY = 0;
let viewportWireframe = false;

const savedRegion = localStorage.getItem('layerlab-region');
if (savedRegion && [...regionSelect.options].some((option) => option.value === savedRegion)) {
    regionSelect.value = savedRegion;
}

const translations = {
    en: {
        navHome: '⌂ Home', navWorkspace: '⬡ Workspace', navModels: '▦ Model library', navGuide: '▤ Print guide', navPrinters: '▧ Compare printers',
        orderPrint: 'Order a print', signIn: 'Sign in', createAccount: 'Create account', signOut: 'Sign out',
        heroEyebrow: 'THE ALL-IN-ONE 3D PRINTING STUDIO', heroTitleOne: 'Build it in 3D.', heroTitleTwo: 'Make it real.',
        heroDescription: 'From your first sketch to your next print, LayerLab brings design, printer comparison, and ordering into one workspace.',
        openWorkspace: 'Open workspace', exploreModels: 'Explore models', heroProof: 'Designed for makers, wherever you print.', previewModel: 'Preview model', sampleModel: 'SAMPLE MODEL / 01',
        toolkitEyebrow: 'THE TOOLKIT', toolkitTitle: 'Everything you need to make.', toolkitDescription: 'Pick a starting point and take your idea one layer further.',
        toolDesignTitle: 'Design in 3D', toolDesignText: 'Import, edit, and export STL models with a live preview.',
        toolPrinterTitle: 'Find the right printer', toolPrinterText: 'Compare model fit, print time, and cost before you commit.',
        toolGuideTitle: 'Learn the basics', toolGuideText: 'Follow practical guides from model prep to your first layer.',
        toolQuoteTitle: 'Get a print quote', toolQuoteText: 'Review regional pricing and shipping, then request a quote.',
        workspaceEyebrow: 'YOUR DIGITAL WORKBENCH', workspaceTitle: 'Make room for your next idea.', workspaceDescription: 'Bring a model in, check its dimensions, and get it ready for the real world.',
        launchWorkspace: 'Launch workspace', workspaceReady: 'Workspace ready', workspaceHint: 'Your files stay on your device in this demo.',
        libraryEyebrow: 'THE MODEL LIBRARY', libraryTitle: 'Good ideas, ready to print.', libraryDescription: 'Explore a few maker favorites to get your next project moving.', browseLibrary: 'Browse all models',
        pricingEyebrow: 'MADE FOR YOUR REGION', pricingTitle: 'A local price, from the first layer.',
        pricingDescription: 'Choose where you’re printing to see an indicative starting price in your local currency. Final quotes depend on material, size, and delivery.',
        startingAt: 'STARTING AT', perStandardPrint: 'per standard PLA print', priceIncludes: 'Basic print prep included', calculateQuote: 'Calculate a quote',
        priceDisclaimer: 'Estimate only. Shipping and local taxes may apply.', printerEyebrow: 'PICK YOUR PROCESS', printerTitle: 'The right machine changes everything.',
        printerDescription: 'A quick look at popular ways to bring a model to life.',
        printerFdm: 'A versatile, approachable choice for everyday prototypes and useful parts.',
        printerResin: 'Fine details and smooth surfaces for miniatures, jewelry, and intricate models.',
        printerSls: 'Strong, functional nylon parts with excellent detail and no support structures.',
        from: 'From', perPrint: '/ print', guideEyebrow: 'FIRST PRINT, NO GUESSWORK', guideTitle: 'Every great print starts with one good layer.',
        guideDescription: 'Learn the essentials: choose a material, orient your model, and get clean results.',
        readPrintGuide: 'Read the print guide', footerNote: '/ 3D print studio for curious makers', printHelp: 'Print help',
        workspaceDialogTitle: 'Bring your model to the bench.', workspaceDialogDescription: 'Select an STL, 3MF, or OBJ file. STL mesh previews are rendered locally in your browser.',
        uploadModel: 'Choose a 3D model', uploadHint: 'STL, 3MF, or OBJ · stays on your device',
        workspaceDialogFootnote: 'Your model stays on your device. 3MF and OBJ previews are not supported yet.',
        orderDialogTitle: 'Let’s make it real.', orderDialogDescription: 'Get an instant, indicative estimate for your region.',
        modelLabel: 'Model', customModel: 'Custom model', materialLabel: 'Material', quantityLabel: 'Quantity',
        estimatedTotal: 'Estimated total', requestQuote: 'Request a quote', quoteDisclaimer: 'No payment required. Final pricing is confirmed with your print provider.',
        customModelNameLabel: 'Custom model name', customModelNamePlaceholder: 'Name your model',
        workspacePageEyebrow: 'YOUR 3D PRINTING TOOLKIT', workspacePageTitle: 'Print Workspace', workspacePageDescription: 'Design, preview, and prepare your next 3D print.',
        exportStl: 'Export STL', importModel: 'Import model', solidView: 'Solid', wireframeView: 'Wireframe', perspective: 'PERSPECTIVE',
        workspaceImportHint: 'Drag to orbit · use the controls to zoom and rotate.', printSetup: 'Print Setup', printerLabel: 'Printer',
        filamentColor: 'Filament color', layerHeight: 'Layer height', infillDensity: 'Infill density',
        estimatedPrint: 'Estimated print', orderThisPrint: 'Order this print', workspaceEstimateNote: 'Estimate uses regional starting rates; final provider quote may vary.',
        printerFits: 'Fits selected printer', readyToMake: 'READY TO MAKE', workspaceLibraryDescription: 'Start with a print-ready example and make it your own.',
        libraryPageTitle: 'Model Library', libraryPageDescription: 'Start with a print-ready example and make it your own.',
        searchModels: 'Search models', searchModelsPlaceholder: 'Search models...', allModels: 'All models',
        filterCalibration: 'Calibration', filterDecor: 'Decor', filterMechanical: 'Mechanical', filterUtility: 'Utility',
        useModel: 'Use this model', noModels: 'No models match your search.',
        guidePageEyebrow: 'LEARN BY MAKING', guidePageTitle: '3D Print Guide', guidePageDescription: 'From your first STL to the first layer on your print bed.',
        guideStepOne: 'Get your model ready', guideStepTwo: 'Choose a material and printer', guideStepThree: 'Slice and print a first layer',
        guideOneTipOne: 'Open the sample or import an ASCII or binary STL. LayerLab treats STL coordinates as millimeters and previews the file locally.',
        guideOneTipTwo: 'Drag to orbit and use the zoom controls to inspect your model. The preview does not edit model geometry.',
        guideOneTipThree: 'For an imported model, check for holes, self-intersections, and thin walls in your slicer. The workspace does not repair meshes.',
        guideTwoTipOne: 'PLA is a friendly starting point for decorative objects and everyday prototypes.',
        guideTwoTipTwo: 'Check the build volume before sending a model. Larger parts may need to be rotated or split.',
        guideTwoTipThree: 'PETG is a tougher filament; resin is useful for fine detail; nylon suits functional parts.',
        guideThreeTipOne: 'Open your print-ready STL in your printer’s slicer to generate toolpaths.',
        guideThreeTipTwo: 'Use your filament manufacturer’s temperature range and your printer’s material profile.',
        guideThreeTipThree: 'Watch the first layer: it should adhere evenly without gaps or excessive nozzle drag.',
        tryWorkspace: 'Try it in the workspace',
        printerPageEyebrow: 'FIND YOUR FIT', printerPageTitle: 'Compare Printers', printerPageDescription: 'Estimates for a standard PLA print. These are sample estimates, not sliced or measured print results.',
        buildVolume: 'Build volume', compatibility: 'Compatibility', fitsSetup: 'Fits this setup', estimatedTime: 'Estimated time', usePrinter: 'Use this printer'
    },
    id: {
        navHome: '⌂ Beranda', navWorkspace: '⬡ Workspace', navModels: '▦ Pustaka model', navGuide: '▤ Panduan cetak', navPrinters: '▧ Bandingkan printer',
        orderPrint: 'Pesan cetak', signIn: 'Masuk', createAccount: 'Buat akun', signOut: 'Keluar',
        heroEyebrow: 'STUDIO CETAK 3D LENGKAP', heroTitleOne: 'Rancang dalam 3D.', heroTitleTwo: 'Jadikan nyata.',
        heroDescription: 'Dari sketsa pertama hingga hasil cetak, LayerLab menyatukan desain, perbandingan printer, dan pemesanan dalam satu workspace.',
        openWorkspace: 'Buka workspace', exploreModels: 'Jelajahi model', heroProof: 'Untuk para maker, di mana pun Anda mencetak.', previewModel: 'Pratinjau model', sampleModel: 'CONTOH MODEL / 01',
        toolkitEyebrow: 'PERANGKAT ANDA', toolkitTitle: 'Semua yang Anda butuhkan untuk berkarya.', toolkitDescription: 'Pilih titik awal dan kembangkan ide Anda selangkah lagi.',
        toolDesignTitle: 'Desain 3D', toolDesignText: 'Impor dan ekspor model STL dengan pratinjau langsung.',
        toolPrinterTitle: 'Temukan printer yang tepat', toolPrinterText: 'Bandingkan ukuran model, waktu cetak, dan biaya.',
        toolGuideTitle: 'Pelajari dasarnya', toolGuideText: 'Ikuti panduan praktis dari persiapan model hingga lapisan pertama.',
        toolQuoteTitle: 'Dapatkan estimasi cetak', toolQuoteText: 'Lihat harga dan pengiriman lokal, lalu ajukan penawaran.',
        workspaceEyebrow: 'MEJA KERJA DIGITAL ANDA', workspaceTitle: 'Siapkan ruang untuk ide berikutnya.', workspaceDescription: 'Masukkan model, periksa ukurannya, dan persiapkan untuk dicetak.',
        launchWorkspace: 'Buka workspace', workspaceReady: 'Workspace siap', workspaceHint: 'Dalam demo ini, file tetap di perangkat Anda.',
        libraryEyebrow: 'PUSTAKA MODEL', libraryTitle: 'Ide menarik, siap dicetak.', libraryDescription: 'Jelajahi model pilihan komunitas maker.', browseLibrary: 'Lihat semua model',
        pricingEyebrow: 'HARGA SESUAI WILAYAH', pricingTitle: 'Harga lokal, mulai dari lapisan pertama.',
        pricingDescription: 'Pilih lokasi cetak untuk melihat perkiraan harga awal dalam mata uang lokal. Harga akhir bergantung pada bahan, ukuran, dan pengiriman.',
        startingAt: 'MULAI DARI', perStandardPrint: 'per cetakan PLA standar', priceIncludes: 'Termasuk persiapan cetak dasar', calculateQuote: 'Hitung estimasi',
        priceDisclaimer: 'Hanya perkiraan. Biaya kirim dan pajak lokal dapat berlaku.', printerEyebrow: 'PILIH PROSES CETAK', printerTitle: 'Printer yang tepat membuat perbedaan.',
        printerDescription: 'Kenali cara populer untuk mewujudkan model Anda.',
        printerFdm: 'Pilihan serbaguna dan mudah untuk prototipe dan komponen sehari-hari.',
        printerResin: 'Detail halus dan permukaan mulus untuk miniatur, perhiasan, dan model rumit.',
        printerSls: 'Komponen nilon yang kuat dan fungsional tanpa struktur penyangga.',
        from: 'Mulai', perPrint: '/ cetak', guideEyebrow: 'CETAK PERTAMA, TANPA RAGU', guideTitle: 'Setiap cetakan hebat dimulai dari satu lapisan yang baik.',
        guideDescription: 'Pelajari dasarnya: pilih bahan, atur posisi model, dan dapatkan hasil rapi.',
        readPrintGuide: 'Baca panduan cetak', footerNote: '/ studio cetak 3D untuk para maker', printHelp: 'Bantuan cetak',
        workspaceDialogTitle: 'Letakkan model Anda di meja kerja.', workspaceDialogDescription: 'Pilih file STL, 3MF, atau OBJ. Pratinjau STL dibuat secara lokal di browser.',
        uploadModel: 'Pilih model 3D', uploadHint: 'STL, 3MF, atau OBJ · tetap di perangkat Anda',
        workspaceDialogFootnote: 'Model tetap di perangkat Anda. Pratinjau 3MF dan OBJ belum didukung.',
        orderDialogTitle: 'Ayo wujudkan.', orderDialogDescription: 'Dapatkan perkiraan harga instan untuk wilayah Anda.',
        modelLabel: 'Model', customModel: 'Model kustom', materialLabel: 'Bahan', quantityLabel: 'Jumlah',
        estimatedTotal: 'Perkiraan total', requestQuote: 'Ajukan penawaran', quoteDisclaimer: 'Tanpa pembayaran. Harga akhir dikonfirmasi oleh penyedia jasa cetak.',
        customModelNameLabel: 'Nama model kustom', customModelNamePlaceholder: 'Beri nama model Anda',
        workspacePageEyebrow: 'PERANGKAT CETAK 3D ANDA', workspacePageTitle: 'Workspace Cetak', workspacePageDescription: 'Desain, pratinjau, dan persiapkan cetakan 3D berikutnya.',
        exportStl: 'Ekspor STL', importModel: 'Impor model', solidView: 'Solid', wireframeView: 'Wireframe', perspective: 'PERSPEKTIF',
        workspaceImportHint: 'Seret untuk mengorbit · gunakan kontrol untuk zoom dan memutar.', printSetup: 'Pengaturan Cetak', printerLabel: 'Printer',
        filamentColor: 'Warna filamen', layerHeight: 'Tinggi lapisan', infillDensity: 'Kepadatan infill',
        estimatedPrint: 'Estimasi cetak', orderThisPrint: 'Pesan cetakan ini', workspaceEstimateNote: 'Estimasi memakai harga awal wilayah; harga akhir dapat berbeda.',
        printerFits: 'Sesuai dengan printer terpilih', readyToMake: 'SIAP DIBUAT', workspaceLibraryDescription: 'Mulai dari contoh siap cetak dan kembangkan ide Anda.',
        libraryPageTitle: 'Pustaka Model', libraryPageDescription: 'Mulai dari contoh siap cetak dan kembangkan ide Anda.',
        searchModels: 'Cari model', searchModelsPlaceholder: 'Cari model...', allModels: 'Semua model',
        filterCalibration: 'Kalibrasi', filterDecor: 'Dekorasi', filterMechanical: 'Mekanis', filterUtility: 'Fungsional',
        useModel: 'Gunakan model ini', noModels: 'Tidak ada model yang cocok dengan pencarian.',
        guidePageEyebrow: 'BELAJAR SAMBIL BERKARYA', guidePageTitle: 'Panduan Cetak 3D', guidePageDescription: 'Dari STL pertama hingga lapisan pertama di alas cetak.',
        guideStepOne: 'Siapkan model Anda', guideStepTwo: 'Pilih bahan dan printer', guideStepThree: 'Slicing dan cetak lapisan pertama',
        guideOneTipOne: 'Buka contoh atau impor STL ASCII atau biner. LayerLab membaca koordinat dalam milimeter dan menampilkan model secara lokal.',
        guideOneTipTwo: 'Seret untuk memutar dan gunakan kontrol zoom untuk melihat model. Pratinjau tidak mengubah geometri model.',
        guideOneTipThree: 'Untuk model impor, periksa lubang, persilangan, dan dinding tipis di slicer Anda. Workspace tidak memperbaiki mesh.',
        guideTwoTipOne: 'PLA adalah pilihan awal yang mudah untuk dekorasi dan prototipe sehari-hari.',
        guideTwoTipTwo: 'Periksa volume cetak sebelum mengirim model. Bagian besar mungkin perlu diputar atau dipisah.',
        guideTwoTipThree: 'PETG lebih tangguh; resin cocok untuk detail halus; nilon sesuai untuk komponen fungsional.',
        guideThreeTipOne: 'Buka STL siap cetak di slicer printer Anda untuk membuat jalur cetak.',
        guideThreeTipTwo: 'Ikuti rentang suhu produsen filamen dan profil bahan printer Anda.',
        guideThreeTipThree: 'Perhatikan lapisan pertama: lapisan harus menempel merata tanpa celah atau goresan nozzle.',
        tryWorkspace: 'Coba workspace',
        printerPageEyebrow: 'TEMUKAN YANG COCOK', printerPageTitle: 'Bandingkan Printer', printerPageDescription: 'Estimasi cetak PLA standar. Ini perkiraan, bukan hasil slicing atau pengukuran.',
        buildVolume: 'Volume cetak', compatibility: 'Kompatibilitas', fitsSetup: 'Sesuai dengan pengaturan ini', estimatedTime: 'Estimasi waktu', usePrinter: 'Gunakan printer ini'
    },
    es: {
        navHome: '⌂ Inicio', navWorkspace: '⬡ Espacio de trabajo', navModels: '▦ Biblioteca de modelos', navGuide: '▤ Guía de impresión', navPrinters: '▧ Comparar impresoras',
        orderPrint: 'Pedir impresión', signIn: 'Iniciar sesión', createAccount: 'Crear cuenta', signOut: 'Cerrar sesión',
        heroEyebrow: 'EL ESTUDIO DE IMPRESIÓN 3D TODO EN UNO', heroTitleOne: 'Diseña en 3D.', heroTitleTwo: 'Hazlo realidad.',
        heroDescription: 'De tu primer boceto a tu próxima impresión, LayerLab reúne diseño, comparación de impresoras y pedidos en un solo espacio.',
        openWorkspace: 'Abrir espacio', exploreModels: 'Explorar modelos', heroProof: 'Para creadores, dondequiera que imprimas.', previewModel: 'Vista previa del modelo', sampleModel: 'MODELO DE MUESTRA / 01',
        toolkitEyebrow: 'HERRAMIENTAS', toolkitTitle: 'Todo lo que necesitas para crear.', toolkitDescription: 'Elige un punto de partida y lleva tu idea un paso más allá.',
        toolDesignTitle: 'Diseño 3D', toolDesignText: 'Importa y exporta modelos STL con vista previa en vivo.',
        toolPrinterTitle: 'Encuentra la impresora ideal', toolPrinterText: 'Compara tamaño, tiempo de impresión y coste.',
        toolGuideTitle: 'Aprende lo básico', toolGuideText: 'Guías prácticas desde preparar el modelo hasta la primera capa.',
        toolQuoteTitle: 'Solicita un presupuesto', toolQuoteText: 'Consulta precios y envíos locales y solicita un presupuesto.',
        workspaceEyebrow: 'TU BANCO DE TRABAJO DIGITAL', workspaceTitle: 'Haz sitio para tu próxima idea.', workspaceDescription: 'Añade un modelo, comprueba sus medidas y prepáralo para imprimir.',
        launchWorkspace: 'Abrir espacio', workspaceReady: 'Espacio listo', workspaceHint: 'En esta demo, tus archivos permanecen en tu dispositivo.',
        libraryEyebrow: 'BIBLIOTECA DE MODELOS', libraryTitle: 'Buenas ideas listas para imprimir.', libraryDescription: 'Descubre modelos favoritos de la comunidad maker.', browseLibrary: 'Ver todos los modelos',
        pricingEyebrow: 'HECHO PARA TU REGIÓN', pricingTitle: 'Precios locales desde la primera capa.',
        pricingDescription: 'Elige dónde imprimir para ver un precio inicial orientativo en tu moneda local. El presupuesto final depende del material, tamaño y envío.',
        startingAt: 'DESDE', perStandardPrint: 'por impresión PLA estándar', priceIncludes: 'Preparación básica incluida', calculateQuote: 'Calcular presupuesto',
        priceDisclaimer: 'Solo estimación. Pueden aplicarse envío e impuestos locales.', printerEyebrow: 'ELIGE TU PROCESO', printerTitle: 'La impresora adecuada lo cambia todo.',
        printerDescription: 'Descubre formas populares de dar vida a un modelo.',
        printerFdm: 'Una opción versátil y accesible para prototipos y piezas de uso diario.',
        printerResin: 'Detalles precisos y superficies lisas para miniaturas, joyería y modelos complejos.',
        printerSls: 'Piezas de nailon resistentes y funcionales sin estructuras de soporte.',
        from: 'Desde', perPrint: '/ impresión', guideEyebrow: 'TU PRIMERA IMPRESIÓN, SIN DUDAS', guideTitle: 'Toda gran impresión comienza con una buena capa.',
        guideDescription: 'Aprende lo esencial: elige material, orienta el modelo y consigue buenos resultados.',
        readPrintGuide: 'Leer la guía de impresión', footerNote: '/ estudio 3D para creadores curiosos', printHelp: 'Ayuda de impresión',
        workspaceDialogTitle: 'Trae tu modelo al banco.', workspaceDialogDescription: 'Elige un STL, 3MF u OBJ. La vista del STL se genera localmente en tu navegador.',
        uploadModel: 'Elegir un modelo 3D', uploadHint: 'STL, 3MF u OBJ · permanece en tu dispositivo',
        workspaceDialogFootnote: 'El modelo permanece en tu dispositivo. La vista previa de 3MF y OBJ aún no está disponible.',
        orderDialogTitle: 'Hagámoslo realidad.', orderDialogDescription: 'Obtén una estimación inmediata para tu región.',
        modelLabel: 'Modelo', customModel: 'Modelo personalizado', materialLabel: 'Material', quantityLabel: 'Cantidad',
        estimatedTotal: 'Total estimado', requestQuote: 'Solicitar presupuesto', quoteDisclaimer: 'Sin pago. El proveedor confirmará el precio final.',
        customModelNameLabel: 'Nombre del modelo personalizado', customModelNamePlaceholder: 'Pon nombre a tu modelo',
        workspacePageEyebrow: 'TUS HERRAMIENTAS DE IMPRESIÓN 3D', workspacePageTitle: 'Espacio de Impresión', workspacePageDescription: 'Diseña, previsualiza y prepara tu próxima impresión 3D.',
        exportStl: 'Exportar STL', importModel: 'Importar modelo', solidView: 'Sólido', wireframeView: 'Malla', perspective: 'PERSPECTIVA',
        workspaceImportHint: 'Arrastra para orbitar · usa los controles para girar y acercar.', printSetup: 'Configuración de impresión', printerLabel: 'Impresora',
        filamentColor: 'Color del filamento', layerHeight: 'Altura de capa', infillDensity: 'Densidad de relleno',
        estimatedPrint: 'Impresión estimada', orderThisPrint: 'Pedir esta impresión', workspaceEstimateNote: 'Estimación con tarifas locales; el presupuesto final puede variar.',
        printerFits: 'Cabe en la impresora seleccionada', readyToMake: 'LISTO PARA CREAR', workspaceLibraryDescription: 'Empieza con un ejemplo listo para imprimir y hazlo tuyo.',
        libraryPageTitle: 'Biblioteca de Modelos', libraryPageDescription: 'Empieza con un ejemplo listo para imprimir y hazlo tuyo.',
        searchModels: 'Buscar modelos', searchModelsPlaceholder: 'Buscar modelos...', allModels: 'Todos',
        filterCalibration: 'Calibración', filterDecor: 'Decoración', filterMechanical: 'Mecánica', filterUtility: 'Utilidad',
        useModel: 'Usar este modelo', noModels: 'No hay modelos que coincidan con tu búsqueda.',
        guidePageEyebrow: 'APRENDE CREANDO', guidePageTitle: 'Guía de Impresión 3D', guidePageDescription: 'Desde tu primer STL hasta la primera capa en la base.',
        guideStepOne: 'Prepara tu modelo', guideStepTwo: 'Elige material e impresora', guideStepThree: 'Laminar e imprimir la primera capa',
        guideOneTipOne: 'Abre el ejemplo o importa un STL ASCII o binario. LayerLab interpreta las coordenadas en milímetros y lo muestra localmente.',
        guideOneTipTwo: 'Arrastra para orbitar y usa el zoom para inspeccionar el modelo. La vista previa no modifica la geometría.',
        guideOneTipThree: 'En los modelos importados, busca agujeros, intersecciones y paredes finas en tu laminador. El espacio no repara mallas.',
        guideTwoTipOne: 'PLA es una opción sencilla para decoración y prototipos cotidianos.',
        guideTwoTipTwo: 'Comprueba el volumen de impresión. Las piezas grandes quizá deban girarse o dividirse.',
        guideTwoTipThree: 'PETG es más resistente; la resina ofrece detalle; el nailon es ideal para piezas funcionales.',
        guideThreeTipOne: 'Abre tu STL listo para imprimir en el laminador de tu impresora para generar trayectorias.',
        guideThreeTipTwo: 'Usa el rango de temperatura del fabricante y el perfil de material de tu impresora.',
        guideThreeTipThree: 'Vigila la primera capa: debe adherirse uniformemente, sin huecos ni roces de la boquilla.',
        tryWorkspace: 'Probar el espacio de trabajo',
        printerPageEyebrow: 'ENCUENTRA TU IMPRESORA', printerPageTitle: 'Comparar Impresoras', printerPageDescription: 'Estimaciones para una impresión PLA estándar. No son resultados medidos ni laminados.',
        buildVolume: 'Volumen de impresión', compatibility: 'Compatibilidad', fitsSetup: 'Compatible con este modelo', estimatedTime: 'Tiempo estimado', usePrinter: 'Usar esta impresora'
    }
};

const savedLanguage = localStorage.getItem('layerlab-language');
if (savedLanguage && translations[savedLanguage]) {
    languageSelect.value = savedLanguage;
}

const formatPrice = (amount, region, options = {}) => {
    const data = config.regions[region];
    return new Intl.NumberFormat(data.locale, {
        style: 'currency',
        currency: data.currency,
        maximumFractionDigits: data.currency === 'IDR' ? 0 : 2,
        ...options
    }).format(amount);
};

function updateQuote() {
    const selectedRegion = regionSelect.value;
    const quantity = Math.min(25, Math.max(1, Number(document.querySelector('#quote-quantity').value) || 1));
    const material = document.querySelector('#quote-material').value;
    const unitPrice = config.regions[selectedRegion].prices[material] ?? 0;
    const total = unitPrice * quantity;
    document.querySelector('#quote-total').textContent = formatPrice(total, selectedRegion);
    const region = config.regions[selectedRegion];
    document.querySelector('#quote-region-note').textContent = `${region.name} · ${region.currency}`;
    customModelName.disabled = Boolean(quoteModelSelect.value);
}

function updateRegion() {
    const regionKey = regionSelect.value;
    const region = config.regions[regionKey];
    setText('#region-name', region.name);
    setText('#currency-code', region.currency);
    setText('#footer-currency', region.currency);
    setText('#starting-price', formatPrice(region.prices.pla, regionKey));
    setText('#printer-price-fdm', formatPrice(region.prices.pla, regionKey));
    setText('#printer-price-resin', formatPrice(region.prices.resin, regionKey));
    setText('#printer-price-sls', formatPrice(region.prices.nylon, regionKey));

    config.printers.forEach((printer) => {
        setText(`#comparison-price-${printer.id}`, formatPrice(region.prices[printer.materialCode], regionKey));
    });

    updateQuote();
    updateWorkspaceEstimate();
}

function setText(selector, value) {
    const element = document.querySelector(selector);
    if (element) element.textContent = value;
}

function updateWorkspaceEstimate() {
    const printerSelect = document.querySelector('#workspace-printer');
    if (!printerSelect) return;

    const selectedPrinter = config.printers.find((printer) => printer.id === Number(printerSelect.value));
    if (!selectedPrinter) return;

    const material = document.querySelector('#workspace-material').value;
    const layerHeight = Number(document.querySelector('#workspace-layer-height').value);
    const infill = Number(document.querySelector('#workspace-infill').value);
    const minutes = Math.round(selectedPrinter.estimatedMinutes * (0.2 / layerHeight) * (0.8 + infill / 100));
    const hours = Math.floor(minutes / 60);
    const remainingMinutes = minutes % 60;
    const weight = Math.round(14 * (0.6 + infill / 50));
    const unitPrice = config.regions[regionSelect.value].prices[material];

    setText('#workspace-price', formatPrice(unitPrice, regionSelect.value));
    setText('#workspace-time', `${hours}h ${String(remainingMinutes).padStart(2, '0')}m`);
    setText('#workspace-weight', `${weight} g`);
    setText('#infill-value', `${infill}%`);
}

function renderImportedStl() {
    if (!viewportCanvas || !stlVertices) return;

    const color = getComputedStyle(document.documentElement).getPropertyValue('--filament-color').trim() || '#c9f65a';
    renderStl(viewportCanvas, stlVertices, {
        rotationX: viewportRotationX,
        rotationY: viewportRotationY,
        zoom: viewportZoom,
        wireframe: viewportWireframe,
        color,
    });
}

function filterLibrary() {
    const query = document.querySelector('#model-search').value.trim().toLowerCase();
    const activeCategory = document.querySelector('.filter-chip.active').dataset.modelFilter;
    let visibleModels = 0;

    document.querySelectorAll('[data-model-card]').forEach((card) => {
        const matchesCategory = activeCategory === 'all' || card.dataset.category === activeCategory;
        const matchesSearch = `${card.dataset.name} ${card.dataset.description}`.includes(query);
        const isVisible = matchesCategory && matchesSearch;
        card.hidden = !isVisible;
        if (isVisible) visibleModels += 1;
    });

    document.querySelector('#library-empty').hidden = visibleModels !== 0;
}

function updateLanguage() {
    const lang = languageSelect.value;
    document.documentElement.lang = lang;
    document.querySelectorAll('[data-i18n]').forEach((element) => {
        const translation = translations[lang][element.dataset.i18n];
        if (translation) element.textContent = translation;
    });
    document.querySelectorAll('[data-i18n-placeholder]').forEach((element) => {
        const translation = translations[lang][element.dataset.i18nPlaceholder];
        if (translation) element.placeholder = translation;
    });
}

document.querySelectorAll('[data-open-dialog]').forEach((button) => {
    button.addEventListener('click', () => {
        const dialog = document.getElementById(button.dataset.openDialog);
        dialog.showModal();
        if (dialog.id === 'order-dialog') updateQuote();
    });
});

document.querySelectorAll('[data-order-model]').forEach((button) => {
    button.addEventListener('click', () => {
        quoteModelSelect.value = button.dataset.orderModel;
        updateQuote();
        const dialog = document.querySelector('#order-dialog');
        dialog.showModal();
    });
});

document.querySelector('#model-upload').addEventListener('change', async (event) => {
    const file = event.target.files[0];
    const extension = file?.name.split('.').pop()?.toLowerCase();
    if (!file) return;

    if (extension !== 'stl') {
        event.target.value = '';
        document.querySelector('#upload-feedback').textContent = 'Local mesh preview currently supports STL files only.';
        return;
    }

    if (file.size > 25 * 1024 * 1024) {
        event.target.value = '';
        document.querySelector('#upload-feedback').textContent = 'STL preview is limited to files smaller than 25 MB.';
        return;
    }

    try {
        stlVertices = parseStl(await file.arrayBuffer());
        importedStlFile = file;
        viewportCanvas.hidden = false;
        viewportSvg.hidden = true;
        viewportZoom = 1;
        viewportRotationX = -0.5;
        viewportRotationY = -0.7;
        viewportOrbitX = viewportRotationX * 180 / Math.PI;
        viewportOrbitY = viewportRotationY * 180 / Math.PI;
        document.querySelector('#export-stl').disabled = false;
        renderImportedStl();
        document.querySelector('#upload-feedback').textContent = `${file.name} · ${(file.size / (1024 * 1024)).toFixed(2)} MB`;
        setText('#workspace-file-name', file.name);
        setText('.viewport-helper', `Local STL preview: ${file.name}`);
    } catch (error) {
        event.target.value = '';
        document.querySelector('#upload-feedback').textContent = error instanceof Error ? error.message : 'Unable to preview this STL file.';
    }
});

document.querySelector('#export-stl').addEventListener('click', () => {
    if (!importedStlFile) return;

    const downloadUrl = URL.createObjectURL(importedStlFile);
    const downloadLink = document.createElement('a');
    downloadLink.href = downloadUrl;
    downloadLink.download = importedStlFile.name;
    downloadLink.click();
    URL.revokeObjectURL(downloadUrl);
});

document.querySelector('#quote-material').addEventListener('change', updateQuote);
document.querySelector('#quote-quantity').addEventListener('input', updateQuote);
quoteModelSelect.addEventListener('change', updateQuote);
regionSelect.addEventListener('change', updateRegion);
regionSelect.addEventListener('change', () => {
    localStorage.setItem('layerlab-region', regionSelect.value);
});
languageSelect.addEventListener('change', () => {
    localStorage.setItem('layerlab-language', languageSelect.value);
    updateLanguage();
});

document.querySelector('#request-quote').addEventListener('click', async (event) => {
    const lang = languageSelect.value;
    const button = event.currentTarget;
    const feedback = document.querySelector('#quote-feedback');
    const messages = {
        en: 'Quote request saved. Your local print provider will confirm the final price.',
        id: 'Permintaan penawaran tersimpan. Penyedia cetak lokal akan mengonfirmasi harga akhir.',
        es: 'Solicitud guardada. Tu proveedor local confirmará el precio final.'
    };
    const modelId = quoteModelSelect.value;
    const payload = {
        region_code: regionSelect.value,
        print_model_id: modelId || null,
        model_name: modelId ? null : customModelName.value.trim(),
        material_code: document.querySelector('#quote-material').value,
        quantity: Number(document.querySelector('#quote-quantity').value)
    };

    feedback.textContent = '';
    button.disabled = true;

    try {
        const response = await fetch('/quotes', {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify(payload)
        });
        const result = await response.json();

        if (!response.ok) {
            feedback.textContent = Object.values(result.errors ?? {}).flat()[0] ?? result.message ?? 'Unable to save your quote request.';
            return;
        }

        feedback.textContent = `${messages[lang]} #${result.quote.id}`;
    } catch (error) {
        feedback.textContent = error instanceof Error ? error.message : 'Unable to save your quote request.';
    } finally {
        button.disabled = false;
    }
});

document.querySelector('.theme-toggle').addEventListener('click', () => {
    document.body.classList.toggle('light-theme');
});

document.querySelectorAll('[data-model-filter]').forEach((button) => {
    button.addEventListener('click', () => {
        document.querySelector('.filter-chip.active')?.classList.remove('active');
        button.classList.add('active');
        filterLibrary();
    });
});

document.querySelector('#model-search')?.addEventListener('input', filterLibrary);

document.querySelectorAll('[data-filament-color]').forEach((button) => {
    button.addEventListener('click', () => {
        document.querySelector('.color-chip.selected')?.classList.remove('selected');
        button.classList.add('selected');
        document.documentElement.style.setProperty('--filament-color', button.dataset.filamentColor);
        document.documentElement.style.setProperty('--filament-filter', {
            '#c9f65a': 'hue-rotate(0deg)',
            '#a98ae9': 'hue-rotate(160deg)',
            '#66c9ef': 'hue-rotate(220deg)',
            '#f29c6b': 'hue-rotate(280deg)',
            '#f3f0fa': 'grayscale(1) brightness(1.7)'
        }[button.dataset.filamentColor]);
        renderImportedStl();
    });
});

document.querySelectorAll('[data-view-mode]').forEach((button) => {
    button.addEventListener('click', () => {
        document.querySelector('[data-view-mode].active')?.classList.remove('active');
        button.classList.add('active');
        viewportWireframe = button.dataset.viewMode === 'wireframe';
        document.querySelector('#editor-viewport')?.classList.toggle('is-wireframe', viewportWireframe);
        renderImportedStl();
    });
});

document.querySelectorAll('[data-model-select]').forEach((button) => {
    button.addEventListener('click', () => {
        quoteModelSelect.value = button.dataset.modelSelect;
        updateQuote();
        setText('#workspace-file-name', `${quoteModelSelect.selectedOptions[0].textContent}.stl`);
    });
});

document.querySelectorAll('[data-select-printer]').forEach((button) => {
    button.addEventListener('click', () => {
        sessionStorage.setItem('layerlab-printer', button.dataset.selectPrinter);
        window.location.assign('/workspace');
    });
});

const workspaceViewport = document.querySelector('#editor-viewport');
const viewportModel = document.querySelector('.viewport-benchy');
if (workspaceViewport && viewportModel) {
    let dragStart = { x: 0, y: 0 };
    let orbitAtDragStart = { x: 0, y: 0 };

    const renderViewportModel = () => {
        if (stlVertices) {
            viewportRotationY = viewportOrbitY * Math.PI / 180;
            viewportRotationX = viewportOrbitX * Math.PI / 180;
            renderImportedStl();
        } else {
            viewportModel.style.transform = `perspective(700px) rotateX(${viewportOrbitX}deg) rotateY(${viewportOrbitY}deg) scale(${viewportZoom})`;
        }
    };

    workspaceViewport.querySelectorAll('.viewport-controls button').forEach((button) => {
        button.addEventListener('click', () => {
            const action = button.getAttribute('aria-label');

            if (action === 'Zoom in') viewportZoom = Math.min(1.7, viewportZoom + 0.1);
            if (action === 'Zoom out') viewportZoom = Math.max(0.65, viewportZoom - 0.1);
            if (action === 'Rotate left') viewportOrbitY -= 30;
            if (action === 'Rotate right') viewportOrbitY += 30;
            if (action === 'Reset view') {
                viewportZoom = 1;
                viewportOrbitX = stlVertices ? -0.5 * 180 / Math.PI : 0;
                viewportOrbitY = stlVertices ? -0.7 * 180 / Math.PI : 0;
                viewportRotationX = -0.5;
                viewportRotationY = -0.7;
            }
            if (action === 'Fit model') {
                viewportZoom = 1;
            }

            renderViewportModel();
        });
    });

    workspaceViewport.addEventListener('pointerdown', (event) => {
        if (event.target.closest('.viewport-controls')) return;

        dragStart = { x: event.clientX, y: event.clientY };
        orbitAtDragStart = { x: viewportOrbitY, y: viewportOrbitX };
        workspaceViewport.setPointerCapture(event.pointerId);
    });

    workspaceViewport.addEventListener('pointermove', (event) => {
        if (!workspaceViewport.hasPointerCapture(event.pointerId)) return;

        viewportOrbitY = orbitAtDragStart.x + (event.clientX - dragStart.x) * 0.35;
        viewportOrbitX = orbitAtDragStart.y + (event.clientY - dragStart.y) * 0.35;
        renderViewportModel();
    });

    window.addEventListener('resize', renderImportedStl);
}

const workspacePrinter = document.querySelector('#workspace-printer');
if (workspacePrinter) {
    const savedPrinter = sessionStorage.getItem('layerlab-printer');
    if (savedPrinter && [...workspacePrinter.options].some((option) => option.value === savedPrinter)) {
        workspacePrinter.value = savedPrinter;
        sessionStorage.removeItem('layerlab-printer');
    }
}

['#workspace-printer', '#workspace-material', '#workspace-layer-height', '#workspace-infill'].forEach((selector) => {
    document.querySelector(selector)?.addEventListener('input', updateWorkspaceEstimate);
    document.querySelector(selector)?.addEventListener('change', updateWorkspaceEstimate);
});

updateRegion();
updateLanguage();
updateWorkspaceEstimate();
