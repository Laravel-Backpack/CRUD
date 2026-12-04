<?php

namespace Backpack\CRUD\Tests\Feature;

use Backpack\Basset\BassetManager;
use Backpack\Basset\Enums\StatusEnum;
use Backpack\Basset\Facades\Basset;
use Backpack\CRUD\app\Http\Controllers\CrudController;
use Backpack\CRUD\app\Library\Widget;
use Backpack\CRUD\CrudManager;
use Backpack\CRUD\Tests\config\CrudPanel\BaseDBCrudPanel;
use Backpack\CRUD\Tests\config\Http\Controllers\UserCrudController;
use Backpack\CRUD\Tests\config\Models\User;
use DOMDocument;
use DOMNode;
use DOMXPath;
use Illuminate\Support\Facades\Blade;

class ListOperationWidgetPositionTest extends BaseDBCrudPanel
{
    protected function defineRoutes($router)
    {
        $router->get('admin/embedded-datatable', function () {
            CrudManager::getCrudPanel(CrudController::class)->setRequest(request());

            return Blade::render('<x-backpack::datatable :controller="$controller" />', [
                'controller' => UserCrudController::class,
            ]);
        });
    }

    protected function setUp(): void
    {
        parent::setUp();

        // Rendering the page must not download CDN assets during this layout test.
        Basset::swap(new class extends BassetManager
        {
            public function basset(string $asset, bool|string $output = true, array $attributes = []): StatusEnum
            {
                return StatusEnum::LOADED;
            }

            public function bassetBlock(string $asset, string $code, bool $output = true, bool $cache = true): StatusEnum
            {
                return StatusEnum::LOADED;
            }

            public function getUrl(string $asset): string
            {
                return '/test-asset';
            }
        });
    }

    public function test_before_content_widget_appears_between_list_heading_and_table(): void
    {
        $this->actingAs(User::find(1));

        Widget::add([
            'name' => 'position_marker',
            'type' => 'card',
            'content' => ['body' => 'Before content marker'],
        ]);

        $response = $this->get('/admin/users');
        $response->assertOk();

        $document = new DOMDocument;
        $previousErrors = libxml_use_internal_errors(true);
        $document->loadHTML($response->getContent());
        libxml_clear_errors();
        libxml_use_internal_errors($previousErrors);

        $xpath = new DOMXPath($document);
        $heading = $xpath->query('//h1[@bp-section="page-heading"]')->item(0);
        $subheading = $xpath->query('//*[@bp-section="page-subheading"]')->item(0);
        $widget = $xpath->query('//*[@data-test-widget="position_marker"]')->item(0);
        $table = $xpath->query('//table[contains(concat(" ", normalize-space(@class), " "), " crud-table ")]')->item(0);

        $this->assertNotNull($heading);
        $this->assertNotNull($subheading);
        $this->assertNotNull($widget);
        $this->assertNotNull($table);
        $this->assertSame('datatable_info_stack_'.$table->getAttribute('id'), $subheading->getAttribute('id'));
        $this->assertCount(1, $xpath->query('//h1[@bp-section="page-heading"]'));
        $this->assertCount(1, $xpath->query('//*[@bp-section="page-subheading"]'));
        $this->assertCount(1, $xpath->query('//*[@data-test-widget="position_marker"]'));
        $this->assertSame('Before content marker', trim($widget->textContent));

        $nodes = iterator_to_array($document->getElementsByTagName('*'));
        $position = fn (DOMNode $node) => array_search($node, $nodes, true);

        $this->assertLessThan($position($widget), $position($heading), 'The list heading must precede the before_content widget.');
        $this->assertLessThan($position($table), $position($widget), 'The before_content widget must precede the table.');
    }

    public function test_embedded_datatable_keeps_its_heading_by_default(): void
    {
        $this->actingAs(User::find(1));

        $response = $this->get('/admin/embedded-datatable');

        $response->assertOk();
        $response->assertSee('bp-section="page-heading"', false);
    }
}
