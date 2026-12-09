<section class="header-operation datatable-header{{ $headerContainerClass ? ' '.$headerContainerClass : '' }} animated fadeIn d-flex mb-2 align-items-baseline d-print-none" bp-section="page-header">
  <h1 class="text-capitalize mb-0" bp-section="page-heading">{!! $crud->getHeading() ?? $crud->entity_name_plural !!}</h1>
  <p class="ms-2 ml-2 mb-0" id="datatable_info_stack_{{ $tableId }}" bp-section="page-subheading">{!! $crud->getSubheading() ?? '' !!}</p>
</section>
