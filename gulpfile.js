'use strict';

const fs = require('fs');
const path = require('path');
const gulp = require('gulp');
const postcss = require('postcss');
const autoprefixer = require('autoprefixer');
const cssnano = require('cssnano');
const sass = require('sass');
const esbuild = require('esbuild');

function ensureDir(dir) {
    fs.mkdirSync(dir, { recursive: true });
}

async function compileScss(srcFile, outFile) {
    const srcPath = path.resolve(__dirname, srcFile);
    const outPath = path.resolve(__dirname, outFile);
    ensureDir(path.dirname(outPath));

    const compiled = sass.compile(srcPath, {
        style: 'compressed',
        sourceMap: false,
    });

    const processed = await postcss([autoprefixer(), cssnano()]).process(compiled.css, {
        from: srcPath,
        to: outPath,
    });

    fs.writeFileSync(outPath, processed.css, 'utf8');
}

function css() {
    return compileScss('./scss/app.scss', './build/css/app.min.css');
}

function settingCss() {
    return compileScss('./scss/setting.scss', './build/css/setting.min.css');
}

function images() {
    return gulp.src('./images/*.{png,jpg,gif,svg,jpeg,webp}').pipe(gulp.dest('./build/images/'));
}

function fonts() {
    return gulp.src('./fonts/*').pipe(gulp.dest('./build/fonts/'));
}

async function typescripts() {
    ensureDir(path.resolve(__dirname, 'build/js'));
    await esbuild.build({
        entryPoints: [path.resolve(__dirname, 'ts/main.ts')],
        bundle: true,
        minify: true,
        format: 'iife',
        target: ['es2018'],
        outfile: path.resolve(__dirname, 'build/js/app.min.js'),
    });
}

async function setting() {
    ensureDir(path.resolve(__dirname, 'build/js'));
    await esbuild.build({
        entryPoints: [path.resolve(__dirname, 'ts/setting.ts')],
        bundle: true,
        minify: true,
        format: 'iife',
        target: ['es2018'],
        outfile: path.resolve(__dirname, 'build/js/setting.min.js'),
    });
}

function watchFiles() {
    gulp.watch(['./ts/**/*.ts', '!./ts/setting.ts'], gulp.series(typescripts));
    gulp.watch(['./ts/setting.ts'], gulp.series(setting));
    gulp.watch(
        ['./scss/app.scss', './scss/modules/**/*.scss', './scss/templates/**/*.scss', './scss/utilities/**/*.scss'],
        gulp.series(css)
    );
    gulp.watch(['./scss/setting.scss'], gulp.series(settingCss));
    gulp.watch(['./images/*'], gulp.series(images));
    gulp.watch(['./fonts/*'], gulp.series(fonts));
}

const js = gulp.parallel(typescripts, setting);
const build = gulp.parallel(css, settingCss, js, images, fonts);
const watch = gulp.series(build, watchFiles);

exports.css = css;
exports.settingCss = settingCss;
exports.js = js;
exports.build = build;
exports.watch = watch;
exports.default = watch;
