const mix = require('laravel-mix');

/*
 |--------------------------------------------------------------------------
 | Mix Asset Management
 |--------------------------------------------------------------------------
 |
 | Mix provides a clean, fluent API for defining some Webpack build steps
 | for your Laravel application. By default, we are compiling the Sass
 | file for the application as well as bundling up all the JS files.
 |
 */

mix.sass('resources/scss/app.scss', 'public/css');
mix.sass('resources/scss/kalaklan.scss', 'public/css');
mix.sass('resources/scss/mabayuan.scss', 'public/css');
mix.sass('resources/scss/identification.scss', 'public/css');
mix.sass('resources/scss/consuelo-norte.scss', 'public/css');
mix.sass('resources/scss/cases/default.scss', 'public/css/cases')
mix.sass('resources/scss/cases/report.scss', 'public/css/cases')
mix.sass('resources/scss/invoices/default.scss', 'public/css/invoices')
mix.sass('resources/scss/santa-rita.scss', 'public/css');
mix.sass('resources/scss/santa-rita-clearance.scss', 'public/css');
mix.sass('resources/scss/santa-rita-identification.scss', 'public/css');
mix.sass('resources/scss/santa-rita-employee-id.scss', 'public/css');
mix.sass('resources/scss/palanginan.scss', 'public/css');
mix.sass('resources/scss/inhobol.scss', 'public/css');
mix.sass('resources/scss/santo-rosario.scss', 'public/css');
mix.sass('resources/scss/santo-rosario-clearance.scss', 'public/css');
mix.sass('resources/scss/malabon.scss', 'public/css');
mix.sass('resources/scss/mambog.scss', 'public/css');
mix.sass('resources/scss/mambog-business-clearance.scss', 'public/css');
mix.sass('resources/scss/binoclutan.scss', 'public/css');
mix.sass('resources/scss/libertador.scss', 'public/css');
mix.sass('resources/scss/pagasa.scss', 'public/css');
mix.sass('resources/scss/san-juan.scss', 'public/css');
mix.sass('resources/scss/sto-domingo.scss', 'public/css');
mix.sass('resources/scss/identification-household.scss', 'public/css');
mix.sass('resources/scss/new-kababae-household.scss', 'public/css');
mix.sass('resources/scss/baretto.scss', 'public/css');
mix.sass('resources/scss/mangan-vaca.scss', 'public/css');
mix.sass('resources/scss/roosevelt.scss', 'public/css');
mix.sass('resources/scss/tibagan.scss', 'public/css');


mix.sass('resources/scss/components/identification/kabataan/default.scss', 'public/css/identification/kabataan');
mix.sass('resources/scss/components/identification/kabataan/san-jose.scss', 'public/css/identification/kabataan');