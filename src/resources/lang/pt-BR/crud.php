<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Backpack Crud Language Lines
    |--------------------------------------------------------------------------
    |
    | The following language lines are used by the CRUD interface.
    | You are free to change them to anything
    | you want to customize your views to better match your application.
    |
    */

    // Forms
    'save_action_save_and_list' => 'Salvar e listar itens',
    'save_action_save_and_new' => 'Salvar e criar novo item',
    'save_action_save_and_edit' => 'Salvar e editar item',
    'save_action_save_and_back' => 'Salvar e voltar',
    'save_action_save_and_preview' => 'Salvar e pré-visualizar',
    'save_action_changed_notification' => 'Comportamento padrão após salvar foi alterado.',

    // Create form
    'add' => 'Adicionar',
    'back_to_all' => 'Voltar para todos ',
    'cancel' => 'Cancelar',
    'add_a_new' => 'Adicionar ',

    // Edit form
    'edit' => 'Editar',
    'save' => 'Salvar',

    // Translatable models
    'edit_translations' => 'EDITAR TRADUÇÕES',
    'language' => 'Idioma',

    // CRUD table view
    'all' => 'Todos ',
    'in_the_database' => 'no banco de dados',
    'list' => 'Lista',
    'reset' => 'Resetar',
    'actions' => 'Ações',
    'preview' => 'Visualizar',
    'delete' => 'Excluir',
    'admin' => 'Admin',
    'details_row' => 'Esta são os detalhes do registro. Faça as modificações necessárias.',
    'details_row_loading_error' => 'Ocorreu um erro durante o carregamento dos detalhes. Por favor, tente novamente.',
    'clone' => 'Clonar',
    'clone_success' => '<strong>Registro clonado</strong><br>Um novo registro foi adicionado, com as mesmas informações deste.',
    'clone_failure' => '<strong>Clonagem falhou</strong><br>O novo registro não pode ser criado. Tente novamente.',

    // Confirmation messages and bubbles
    'delete_confirm' => 'Tem certeza que deseja excluir este item?',
    'delete_confirmation_title' => 'Item excluído',
    'delete_confirmation_message' => 'Item excluído com sucesso.',
    'delete_confirmation_not_title' => 'Item não excluído',
    'delete_confirmation_not_message' => 'Ocorreu um erro. O item pode não ter sido excluído.',
    'delete_confirmation_not_deleted_title' => 'Item não excluído',
    'delete_confirmation_not_deleted_message' => 'Nada aconteceu. Seu item está seguro.',

    // Bulk actions
    'bulk_no_entries_selected_title' => 'Nenhum registro selecionado',
    'bulk_no_entries_selected_message' => 'Por favor selecione um ou mais itens para realizar uma ação em massa.',
    'bulk_operation_are_you_sure' => 'Você tem certeza que deseja realizar esta ação nestes :number registros?',

    // Bulk delete
    'bulk_delete_are_you_sure' => 'Você tem certeza que deseja excluir estes :number registros?',
    'bulk_delete_sucess_title' => 'Registros excluídos!',
    'bulk_delete_sucess_message' => ' itens foram excluídos',
    'bulk_delete_error_title' => 'Exclusão falhou',
    'bulk_delete_error_message' => 'Um ou mais itens não foram puderam ser excluídos',

    // Bulk clone
    'bulk_clone_are_you_sure' => 'Você tem certeza que deseja clonar estes :number registros?',
    'bulk_clone_sucess_title' => 'Registros clonados',
    'bulk_clone_sucess_message' => ' itens foram clonados.',
    'bulk_clone_error_title' => 'Clonagem falhou',
    'bulk_clone_error_message' => 'Um ou mais registros não puderam ser criados. Por favor, tente novamente.',

    // Ajax errors
    'ajax_error_title' => 'Erro',
    'ajax_error_text' => 'Erro ao carregar. Por favor, atualize a página.',

    // DataTables translation
    'emptyTable' => 'Nenhum dado cadastrado na tabela',
    'info' => 'Exibindo _START_ a _END_ de _TOTAL_ registros',
    'infoEmpty' => 'Nenhum registro',
    'infoFiltered' => '(filtrados de _MAX_ registros)',
    'infoPostFix' => '.',
    'thousands' => ',',
    'lengthMenu' => '_MENU_ registros por página',
    'loadingRecords' => 'Carregando...',
    'processing' => 'Processando...',
    'search' => 'Pesquisar',
    'zeroRecords' => 'Nenhum registro encontrado',
    'paginate' => [
        'first' => 'Primeira',
        'last' => 'Última',
        'next' => 'Próxima',
        'previous' => 'Anterior',
    ],
    'aria' => [
        'sortAscending' => ': clique para ordenar de forma ascendente',
        'sortDescending' => ': clique para ordenar de forma descendente',
    ],
    'export' => [
        'export' => 'Exportar',
        'copy' => 'Copiar',
        'excel' => 'Excel',
        'csv' => 'CSV',
        'pdf' => 'PDF',
        'print' => 'Imprimir',
        'column_visibility' => 'Visibilidade da coluna',
    ],
    'custom_views' => [
        'title' => 'visualizações personalizadas',
        'title_short' => 'visualizações',
        'default' => 'padrão',
    ],

    // global crud - errors
    'unauthorized_access' => 'Acesso negado - você não possui a permissão necessária para acessar esta página.',
    'please_fix' => 'Por favor, corrija os seguintes erros:',

    // global crud - success / error notification bubbles
    'insert_success' => 'Item cadastrado com sucesso.',
    'update_success' => 'Item atualizado com sucesso.',

    // CRUD reorder view
    'reorder' => 'Reordenar',
    'reorder_text' => 'Use arrastar-e-soltar para reordenar.',
    'reorder_success_title' => 'Pronto',
    'reorder_success_message' => 'Sua ordenação foi salva.',
    'reorder_error_title' => 'Erro',
    'reorder_error_message' => 'Sua ordenação não foi salva.',

    // CRUD yes/no
    'yes' => 'Sim',
    'no' => 'Não',

    // CRUD filters navbar view
    'filters' => 'Filtros',
    'toggle_filters' => 'Alternar filtros',
    'remove_filters' => 'Remover filtros',
    'apply' => 'Aplicar',

    //filters language strings
    'today' => 'Hoje',
    'yesterday' => 'Ontem',
    'last_7_days' => 'Últimos 7 dias',
    'last_30_days' => 'Últimos 30 dias',
    'this_month' => 'Este mês',
    'last_month' => 'Mês passado',
    'custom_range' => 'Período personalizado',
    'weekLabel' => 'S',

    // Fields
    'browse_uploads' => 'Pesquisar uploads',
    'select_all' => 'Selecionar todos',
    'unselect_all' => 'Desmarcar todos',
    'select_files' => 'Selecionar todos os arquivos',
    'select_file' => 'Selecionar arquivo',
    'clear' => 'Limpar',
    'page_link' => 'URL da Página',
    'page_link_placeholder' => 'http://exemplo.com',
    'internal_link' => 'Link Interno',
    'internal_link_placeholder' => 'Endereço interno. Ex: \'admin/pagina\' (sem aspas) para \':url\'',
    'external_link' => 'Link Externo',
    'choose_file' => 'Escolher arquivo',
    'new_item' => 'Novo Item',
    'select_entry' => 'Selecionar um registro',
    'select_entries' => 'Selecionar registros',
    'select_value_not_in_options' => 'O valor atual não está disponível na lista de opções.',
    'upload_multiple_files_selected' => 'Arquivos selecionados. Depois de salvar, eles aparecerão acima.',
    'upload_file_type_not_allowed' => 'O tipo de arquivo ":extension" não é permitido.',
    'image_file_too_big' => 'Por favor, escolha uma imagem com menos de :size bytes.',
    'image_not_an_image' => '<strong>Por favor, escolha um arquivo de imagem</strong><br>O arquivo que você escolheu não parece ser uma imagem.',
    'date_picker_wrong_format' => '<strong>Ops!</strong><br>Não reconhecemos esse formato de data. Certifique-se de usar a combinação aaaa mm dd.',
    'video_unknown_error' => 'Ocorreu um erro desconhecido, por favor, tente novamente.',
    'video_invalid_url' => 'Por favor, informe uma URL válida do YouTube ou do Vimeo.',
    'video_id_not_detected' => 'Não foi possível detectar um ID do YouTube ou do Vimeo. Por favor, tente obter a URL novamente.',
    'video_still_loading' => '<strong>Por favor, aguarde.</strong><br>Os detalhes do vídeo ainda estão sendo carregados. Aguarde um momento ou tente novamente.',

    //Table field
    'table_cant_add' => 'Não foi possível adicionar um(a) novo(a) :entity',
    'table_max_reached' => 'Limite de :max alcançado',

    // google_map
    'google_map_locate' => 'Obter minha localização',

    // File manager
    'file_manager' => 'Gerenciador de Arquivos',

    // InlineCreateOperation
    'related_entry_created_success' => 'Registro relacionado foi criado e selecionado.',
    'related_entry_created_error' => 'Não foi possível criar um registro relacionado.',
    'inline_saving' => 'Salvando...',

    // returned when no translations found in select inputs
    'empty_translations' => '(vazio)',

    // Date & time localization for air-datepicker
    'date_time' => [
        'days' => ['Domingo', 'Segunda-feira', 'Terça-feira', 'Quarta-feira', 'Quinta-feira', 'Sexta-feira', 'Sábado'],
        'daysShort' => ['Dom', 'Seg', 'Ter', 'Qua', 'Qui', 'Sex', 'Sáb'],
        'daysMin' => ['Do', 'Se', 'Te', 'Qu', 'Qu', 'Se', 'Sá'],
        'months' => ['Janeiro', 'Fevereiro', 'Março', 'Abril', 'Maio', 'Junho', 'Julho', 'Agosto', 'Setembro', 'Outubro', 'Novembro', 'Dezembro'],
        'monthsShort' => ['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun', 'Jul', 'Ago', 'Set', 'Out', 'Nov', 'Dez'],
        'dateFormat' => 'dd/MM/yyyy',
        'timeFormat' => 'HH:mm',
        'firstDay' => 0, // 0 = Sunday
    ],

    // Quick button messages
    'quick_button_ajax_error_title' => 'A solicitação falhou!',
    'quick_button_ajax_error_message' => 'Ocorreu um erro ao processar sua solicitação.',
    'quick_button_ajax_success_title' => 'Solicitação concluída!',
    'quick_button_ajax_success_message' => 'Sua solicitação foi concluída com sucesso.',

    // translations
    'no_attributes_translated' => 'Este registro não está traduzido para :locale.',
    'no_attributes_translated_href_text' => 'Preencher os campos a partir de :locale',
];
