<?php

namespace App\Core;

/**
 * Renderer view-ova. View se renderira u buffer i ubacuje u layout
 * kroz varijablu $content. Podaci se prosljeđuju kao asocijativno polje.
 */
class View
{
    public static function render(string $view, array $data = [], ?string $layout = 'main'): void
    {
        $viewFile = ROOT . '/app/Views/' . str_replace('.', '/', $view) . '.php';
        if (!file_exists($viewFile)) {
            throw new \RuntimeException("View ne postoji: {$view} ({$viewFile})");
        }

        extract($data, EXTR_SKIP);

        ob_start();
        require $viewFile;
        $content = ob_get_clean();

        if ($layout === null) {
            echo $content;
            return;
        }

        $layoutFile = ROOT . '/app/Views/layouts/' . $layout . '.php';
        if (!file_exists($layoutFile)) {
            throw new \RuntimeException("Layout ne postoji: {$layout}");
        }
        require $layoutFile;
    }
}
