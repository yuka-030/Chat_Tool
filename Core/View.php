<?php

declare(strict_types=1);

namespace Core;

final class View
{
    private string $basePath;
    private array $sections = [];
    private ?string $currentSection = null;
    private ?string $layout = null;

    public function __construct(string $basePath = __DIR__ . '/../App/Views/')
    {
        $this->basePath = rtrim($basePath, '/');
    }

    /**
     * ビューおよび親レイアウトのレンダリング
     */
    public function render(string $view, array $data = []): void
    {
        $file = $this->resolve($view);
        if (!is_file($file)) {
            throw new \RuntimeException("View file not found: {$file}");
        }

        // ビューのファイルを読み込み、@構文をPHPコードに変換する
        $content = file_get_contents($file);
        $compiledPhp = $this->compile($content);

        // データを変数として展開
        extract($data, EXTR_SKIP);

        // 変換後のPHPコードを文字列として実行（出力バッファリングを使用）
        ob_start();
        eval('?>' . $compiledPhp);
        $output = ob_get_clean();

        // 親レイアウトが指定されている場合、レイアウトファイルも同様に変換して結合
        if ($this->layout !== null) {
            $layoutFile = $this->resolve($this->layout);
            if (!is_file($layoutFile)) {
                throw new \RuntimeException("Layout file not found: {$layoutFile}");
            }

            $layoutContent = file_get_contents($layoutFile);
            $compiledLayout = $this->compile($layoutContent);

            ob_start();
            eval('?>' . $compiledLayout);
            echo ob_get_clean();
        } else {
            echo $output;
        }
    }

    /**
     * @構文や{{ }}、{!! !!}をPHPの標準コードに置換する
     */
    private function compile(string $code): string
    {
        // {!! $message !!} をエスケープなしの出力に変換
        $code = preg_replace('/\{!!\s*(.*?)\s*!!\}/', '<?php echo $1; ?>', $code);

        // {{ $item }} をエスケープありの出力に変換
        $code = preg_replace('/\{\{\s*(.*?)\s*\}\}/', '<?php echo htmlspecialchars((string)($1), ENT_QUOTES, \'UTF-8\'); ?>', $code);

        // @extends('...') の変換
        $code = preg_replace('/@extends\(\s*\'(.*?)\'\s*\)/', '<?php $this->extends(\'$1\'); ?>', $code);

        // @section('...') の変換
        $code = preg_replace('/@section\(\s*\'(.*?)\'\s*\)/', '<?php $this->section(\'$1\'); ?>', $code);

        // @endsection の変換
        $code = preg_replace('/@endsection/', '<?php $this->endSection(); ?>', $code);

        // @yield('...') の変換
        $code = preg_replace('/@yield\(\s*\'(.*?)\'\s*\)/', '<?php $this->yield(\'$1\'); ?>', $code);

        // @if(...) の変換
        $code = preg_replace('/@if\s*\((.*?)\)/', '<?php if($1): ?>', $code);

        // @else の変換
        $code = preg_replace('/@else/', '<?php else: ?>', $code);

        // @endif の変換
        $code = preg_replace('/@endif/', '<?php endif; ?>', $code);

        // @foreach(...) の変換
        $code = preg_replace('/@foreach\s*\((.*?)\)/', '<?php foreach($1): ?>', $code);

        // @endforeach の変換
        $code = preg_replace('/@endforeach/', '<?php endforeach; ?>', $code);

        return $code;
    }

    public function extends(string $layout): void
    {
        $this->layout = $layout;
    }

    public function section(string $name): void
    {
        $this->currentSection = $name;
        ob_start();
    }

    public function endSection(): void
    {
        if ($this->currentSection === null) {
            return;
        }
        $this->sections[$this->currentSection] = ob_get_clean();
        $this->currentSection = null;
    }

    public function yield(string $name): void
    {
        echo $this->sections[$name] ?? '';
    }

    private function resolve(string $view): string
    {
        $view = ltrim($view, '/');
        $view = str_replace('.', '/', $view);
        return "{$this->basePath}/{$view}.php";
    }
}
