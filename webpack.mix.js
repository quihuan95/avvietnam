let glob = require('glob');

configs = [
    './platform/*/webpack.mix.js',
    './platform/**/*/webpack.mix.js',
];

mix.copy('vendor/proengsoft/laravel-jsvalidation/resources/views', 'resources/views/vendor/jsvalidation')
.copy('vendor/proengsoft/laravel-jsvalidation/public', 'public/vendor/jsvalidation');

configs.forEach(config => glob.sync(config).forEach(item => require(item)));
