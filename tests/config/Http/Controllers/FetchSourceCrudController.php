<?php

namespace Backpack\CRUD\Tests\config\Http\Controllers;

use Backpack\CRUD\app\Http\Controllers\CrudController;
use Backpack\CRUD\Tests\config\Models\Article;

/**
 * Test double mimicking the PRO FetchOperation contract used by the save-time relation
 * guard, so the `relation_options_query_source` branch can be exercised without PRO.
 */
class FetchSourceCrudController extends CrudController
{
    use \Backpack\CRUD\app\Http\Controllers\Operations\CreateOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\UpdateOperation;

    public function setup()
    {
        $this->crud->setModel(Article::class);
        $this->crud->setRoute('fetch-source');
    }

    public function getRelationFetchQuery(string $fetchMethod)
    {
        $queries = [
            'fetchPlanet' => function ($query) {
                return $query->where('id', 1);
            },
            'fetchRole' => function ($query) {
                return $query->where('id', 1);
            },
            // the methods ajax fields resolve to, by their entity
            'fetchPlanets' => function ($query) {
                return $query->where('id', 1);
            },
            'fetchRoles' => function ($query) {
                return $query->where('id', 1);
            },
            'fetchSuperArticles' => function ($query) {
                return $query->where('id', 1);
            },
            'fetchModeratorUser' => function ($query) {
                return $query->where('id', 1);
            },
            // the method a morph option listing User resolves to by convention
            'fetchUser' => function ($query) {
                return $query->where('id', 1);
            },
        ];

        $query = $queries[$fetchMethod] ?? null;

        return is_callable($query) ? $query : null;
    }

    /**
     * Put a controller exposing a fetch query behind the current request, the way the
     * CrudController is the route's controller during a real save. v6 has no
     * setController(), so the guard reads the controller from request()->route().
     */
    public static function bindToRequest($crudPanel): void
    {
        $controller = new self();

        $request = \Illuminate\Http\Request::create('/admin/fetch-source', 'POST');
        $request->setRouteResolver(function () use ($controller) {
            return new class($controller)
            {
                public function __construct(private $controller)
                {
                }

                public function getController()
                {
                    return $this->controller;
                }
            };
        });

        $crudPanel->setRequest($request);
    }
}
