@extends(backpack_view('blank'))

@php
  $defaultBreadcrumbs = [
    trans('backpack::crud.admin') => url(config('backpack.base.route_prefix'), 'dashboard'),
    $crud->entity_name_plural => url($crud->route),
    trans('backpack::crud.list') => false,
  ];

  // if breadcrumbs aren't defined in the CrudController, use the default breadcrumbs
  $breadcrumbs = $breadcrumbs ?? $defaultBreadcrumbs;
  $tableId = \Backpack\CRUD\app\View\Components\Datatable::tableIdFor($controller);
@endphp

@section('header')
  @include('crud::components.datatable.header', ['crud' => $crud, 'tableId' => $tableId, 'headerContainerClass' => 'container-fluid'])
@endsection

@section('content')
  {{-- Default box --}}
  <div class="row" bp-section="crud-operation-list">

    {{-- THE ACTUAL CONTENT --}}
    <div class="{{ $crud->getListContentClass() }}">

      <x-backpack::datatable :controller="$controller" :crud="$crud" :modifiesUrl="true" :showHeading="false" />

    </div>

  </div>

@endsection
