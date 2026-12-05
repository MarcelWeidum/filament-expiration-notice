<?php

declare(strict_types=1);

namespace MarcelWeidum\ExpirationNoticePlugin\Tests;

use BladeUI\Heroicons\BladeHeroiconsServiceProvider;
use BladeUI\Icons\BladeIconsServiceProvider;
use Filament\Panel;
use Filament\Support\Facades\FilamentAsset;
use Filament\Support\Facades\FilamentView;
use Filament\Support\SupportServiceProvider;
use Filament\View\PanelsRenderHook;
use Illuminate\Support\ServiceProvider;
use Livewire\LivewireServiceProvider;
use MarcelWeidum\ExpirationNoticePlugin\ExpirationNoticePlugin;
use MarcelWeidum\ExpirationNoticePlugin\ExpirationNoticeServiceProvider;
use Orchestra\Testbench\TestCase;
use PHPUnit\Framework\Attributes\Test;

final class ExpirationNoticeTest extends TestCase
{
    #[Test]
    public function it_registers_the_plugin_with_a_filament_panel(): void
    {
        $plugin = ExpirationNoticePlugin::make();
        $panel = Panel::make()->id('test')->plugin($plugin);

        $plugin->boot($panel);

        $this->assertSame($plugin, $panel->getPlugin('filament-expiration-notice'));
    }

    #[Test]
    public function it_registers_the_compiled_javascript_asset(): void
    {
        $scripts = FilamentAsset::getScripts(['marcelweidum/filament-expiration-notice']);

        $this->assertCount(1, $scripts);
        $script = array_values($scripts)[0];
        $this->assertSame('filament-expiration-notice-scripts', $script->getId());
        $this->assertFileExists($script->getPath());
    }

    #[Test]
    public function it_renders_the_translated_expiration_modal_in_the_panel_hook(): void
    {
        $html = FilamentView::renderHook(PanelsRenderHook::BODY_START)->toHtml();

        $this->assertStringContainsString('session-expired', $html);
        $this->assertStringContainsString('Session expired', $html);
        $this->assertStringContainsString('Refresh page', $html);
        $this->assertStringContainsString('window.location.reload()', $html);
    }

    /**
     * @return array<class-string<ServiceProvider>>
     */
    protected function getPackageProviders($app): array
    {
        return [
            BladeIconsServiceProvider::class,
            BladeHeroiconsServiceProvider::class,
            LivewireServiceProvider::class,
            SupportServiceProvider::class,
            ExpirationNoticeServiceProvider::class,
        ];
    }
}
