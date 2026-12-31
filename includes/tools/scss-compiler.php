<?php
// runtime scss compiler
use ScssPhp\ScssPhp\Compiler;
use ScssPhp\ScssPhp\OutputStyle;
use ScssPhp\ScssPhp\Logger\QuietLogger;

function dd_compile_scss(): void {
    if ( ! class_exists( Compiler::class ) ) {
        return;
    }

    if ( ! defined( 'IS_SCSS_COMPILE' ) || ! IS_SCSS_COMPILE ) {
        return;
    }

    // skip background requests
    if (
        ( function_exists( 'wp_doing_ajax' ) && wp_doing_ajax() ) ||
        ( function_exists( 'wp_doing_cron' ) && wp_doing_cron() ) ||
        ( defined( 'REST_REQUEST' ) && REST_REQUEST )
    ) {
        return;
    }

    $theme_dir = defined( 'THEME_DIR' ) ? THEME_DIR : get_template_directory();
    $scss_dir  = $theme_dir . '/assets/scss/';
    $css_file  = $theme_dir . '/assets/css/main.min.css';

    if ( ! is_dir( $scss_dir ) ) {
        return;
    }

    if ( ! file_exists( $css_file ) ) {
        dd_execute_scss_compile( $scss_dir, $css_file );
        return;
    }

    $css_mtime     = filemtime( $css_file );
    $needs_compile = false;

    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator( $scss_dir, FilesystemIterator::SKIP_DOTS )
    );

    foreach ( $iterator as $file ) {
        if ( $file->getExtension() !== 'scss' ) {
            continue;
        }
        if ( $file->getMTime() > $css_mtime ) {
            $needs_compile = true;
            break;
        }
    }

    if ( $needs_compile ) {
        dd_execute_scss_compile( $scss_dir, $css_file );
    }
}

function dd_execute_scss_compile( string $scss_dir, string $css_file ) {
    try {
        $compiler = new Compiler();

        // suppress stderr stream writes on windows web servers
        if ( class_exists( QuietLogger::class ) ) {
            $compiler->setLogger( new QuietLogger() );
        }

        $compiler->setImportPaths( $scss_dir );
        $compiler->setOutputStyle( OutputStyle::COMPRESSED );

        $main_file = $scss_dir . 'main.scss';
        if ( file_exists( $main_file ) && method_exists( $compiler, 'compileFile' ) ) {
            $compiled_css = $compiler->compileFile( $main_file )->getCss();
        } else {
            $compiled_css = $compiler->compileString( '@import "main.scss";' )->getCss();
        }

        $css_dir = dirname( $css_file );
        if ( ! is_dir( $css_dir ) ) {
            wp_mkdir_p( $css_dir );
        }

        file_put_contents( $css_file, $compiled_css );
    } catch ( Throwable $exception ) {
        error_log( 'scss compiler error: ' . $exception->getMessage() );
    }
}

dd_compile_scss();
