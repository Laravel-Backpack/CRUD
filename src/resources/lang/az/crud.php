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
    'save_action_save_and_list' => 'Yadda saxla və siyahıya bax',
    'save_action_save_and_new' => 'Yadda saxla və yeni element yarat',
    'save_action_save_and_edit' => 'Yadda saxla və bu elementi redaktə et',
    'save_action_save_and_back' => 'Yadda saxla və geri qayıt',
    'save_action_save_and_preview' => 'Yadda saxla və ön baxış et',
    'save_action_changed_notification' => 'Yadda saxladıqdan sonrakı standart davranış dəyişdirildi.',

    // Create form
    'add' => 'Əlavə et',
    'back_to_all' => 'Siyahıya qayıt: ',
    'cancel' => 'Ləğv et',
    'add_a_new' => 'Yeni əlavə et: ',

    // Edit form
    'edit' => 'Redaktə et',
    'save' => 'Yadda saxla',

    // Translatable models
    'edit_translations' => 'Tərcümə',
    'language' => 'Dil',

    // CRUD table view
    'all' => 'Hamısı: ',
    'in_the_database' => 'verilənlər bazasında',
    'list' => 'Siyahı',
    'reset' => 'Sıfırla',
    'actions' => 'Əməliyyatlar',
    'preview' => 'Ön baxış',
    'delete' => 'Sil',
    'admin' => 'Admin',
    'details_row' => 'Bu, təfərrüat sətridir. İstədiyiniz kimi dəyişin.',
    'details_row_loading_error' => 'Təfərrüatlar yüklənərkən xəta baş verdi. Yenidən cəhd edin.',
    'clone' => 'Klonla',
    'clone_success' => '<strong>Qeyd klonlandı</strong><br>Bununla eyni məlumatlara malik yeni qeyd əlavə edildi.',
    'clone_failure' => '<strong>Klonlama alınmadı</strong><br>Yeni qeyd yaradıla bilmədi. Yenidən cəhd edin.',

    // Confirmation messages and bubbles
    'delete_confirm' => 'Bu elementi silmək istədiyinizə əminsiniz?',
    'delete_confirmation_title' => 'Element silindi',
    'delete_confirmation_message' => 'Element uğurla silindi.',
    'delete_confirmation_not_title' => 'SİLİNMƏDİ',
    'delete_confirmation_not_message' => "Xəta baş verdi. Element silinməmiş ola bilər.",
    'delete_confirmation_not_deleted_title' => 'Silinmədi',
    'delete_confirmation_not_deleted_message' => 'Heç nə baş vermədi. Elementiniz təhlükəsizdir.',

    // Bulk actions
    'bulk_no_entries_selected_title' => 'Heç bir qeyd seçilməyib',
    'bulk_no_entries_selected_message' => 'Toplu əməliyyat aparmaq üçün bir və ya bir neçə element seçin.',
    'bulk_operation_are_you_sure' => 'Bu :number qeyd üzərində bu əməliyyatı yerinə yetirmək istədiyinizə əminsiniz?',

    // Bulk delete
    'bulk_delete_are_you_sure' => 'Bu :number qeydi silmək istədiyinizə əminsiniz?',
    'bulk_delete_sucess_title' => 'Qeydlər silindi',
    'bulk_delete_sucess_message' => ' element silindi',
    'bulk_delete_error_title' => 'Silmək alınmadı',
    'bulk_delete_error_message' => 'Bir və ya bir neçə element silinə bilmədi',

    // Bulk clone
    'bulk_clone_are_you_sure' => 'Bu :number qeydi klonlamaq istədiyinizə əminsiniz?',
    'bulk_clone_sucess_title' => 'Qeydlər klonlandı',
    'bulk_clone_sucess_message' => ' element klonlandı.',
    'bulk_clone_error_title' => 'Klonlama alınmadı',
    'bulk_clone_error_message' => 'Bir və ya bir neçə qeyd yaradıla bilmədi. Yenidən cəhd edin.',

    // Ajax errors
    'ajax_error_title' => 'Xəta',
    'ajax_error_text' => 'Səhifə yüklənərkən xəta baş verdi. Səhifəni yeniləyin.',

    // DataTables translation
    'emptyTable' => 'Cədvəldə məlumat yoxdur',
    'info' => '_TOTAL_ qeyddən _START_-_END_ arası göstərilir',
    'infoEmpty' => 'Qeyd yoxdur',
    'infoFiltered' => '(cəmi _MAX_ qeyd arasından filtrlənib)',
    'infoPostFix' => '.',
    'thousands' => ' ',
    'lengthMenu' => 'Səhifədə _MENU_ qeyd',
    'loadingRecords' => 'Yüklənir...',
    'processing' => 'Emal edilir...',
    'search' => 'Axtar',
    'zeroRecords' => 'Uyğun qeyd tapılmadı',
    'paginate' => [
        'first' => 'Birinci',
        'last' => 'Sonuncu',
        'next' => 'Növbəti',
        'previous' => 'Əvvəlki',
    ],
    'aria' => [
        'sortAscending' => ': sütunu artan sıra ilə düzmək üçün aktivləşdirin',
        'sortDescending' => ': sütunu azalan sıra ilə düzmək üçün aktivləşdirin',
    ],
    'export' => [
        'export' => 'İxrac et',
        'copy' => 'Kopyala',
        'excel' => 'Excel',
        'csv' => 'CSV',
        'pdf' => 'PDF',
        'print' => 'Çap et',
        'column_visibility' => 'Sütunların görünüşü',
    ],
    'custom_views' => [
        'title' => 'xüsusi görünüşlər',
        'title_short' => 'görünüşlər',
        'default' => 'standart',
    ],

    // global crud - errors
    'unauthorized_access' => 'İcazəsiz giriş - bu səhifəni görmək üçün lazımi icazəniz yoxdur.',
    'please_fix' => 'Aşağıdakı xətaları düzəldin:',

    // global crud - success / error notification bubbles
    'insert_success' => 'Element uğurla əlavə edildi.',
    'update_success' => 'Element uğurla dəyişdirildi.',

    // CRUD reorder view
    'reorder' => 'Yenidən sırala',
    'reorder_text' => 'Yenidən sıralamaq üçün sürükləyib buraxın.',
    'reorder_success_title' => 'Hazırdır',
    'reorder_success_message' => 'Sıralama yadda saxlanıldı.',
    'reorder_error_title' => 'Xəta',
    'reorder_error_message' => 'Sıralama yadda saxlanılmadı.',

    // CRUD yes/no
    'yes' => 'Bəli',
    'no' => 'Xeyr',

    // CRUD filters navbar view
    'filters' => 'Filtrlər',
    'toggle_filters' => 'Filtrləri göstər/gizlət',
    'remove_filters' => 'Filtrləri sil',
    'apply' => 'Tətbiq et',

    //filters language strings
    'today' => 'Bu gün',
    'yesterday' => 'Dünən',
    'last_7_days' => 'Son 7 gün',
    'last_30_days' => 'Son 30 gün',
    'this_month' => 'Bu ay',
    'last_month' => 'Keçən ay',
    'custom_range' => 'Xüsusi aralıq',
    'weekLabel' => 'H',

    // Fields
    'browse_uploads' => 'Yüklənmiş fayllara bax',
    'select_all' => 'Hamısını seç',
    'unselect_all' => 'Seçimi ləğv et',
    'select_files' => 'Faylları seç',
    'select_file' => 'Fayl seç',
    'clear' => 'Təmizlə',
    'page_link' => 'Səhifə keçidi',
    'page_link_placeholder' => 'http://example.com/sehife',
    'internal_link' => 'Daxili keçid',
    'internal_link_placeholder' => 'Daxili slug. Məs: \':url\' üçün \'admin/page\' (dırnaqsız)',
    'external_link' => 'Xarici keçid',
    'choose_file' => 'Fayl seçin',
    'new_item' => 'Yeni element',
    'select_entry' => 'Qeyd seçin',
    'select_entries' => 'Qeydləri seçin',
    'select_value_not_in_options' => 'Cari dəyər seçimlər siyahısında yoxdur.',
    'upload_multiple_files_selected' => 'Fayllar seçildi. Yadda saxladıqdan sonra yuxarıda görünəcək.',
    'upload_file_type_not_allowed' => '":extension" fayl tipinə icazə verilmir.',
    'image_file_too_big' => ':size baytdan kiçik şəkil seçin.',
    'image_not_an_image' => '<strong>Şəkil faylı seçin</strong><br>Seçdiyiniz fayl şəklə oxşamır.',
    'date_picker_wrong_format' => '<strong>Vay!</strong><br>Təəssüf ki, bu tarix formatı tanınmadı. İl, ay, gün (yyyy mm dd) ardıcıllığından istifadə edin.',
    'video_unknown_error' => 'Naməlum xəta baş verdi, yenidən cəhd edin.',
    'video_invalid_url' => 'Düzgün YouTube və ya Vimeo URL-i daxil edin.',
    'video_id_not_detected' => 'YouTube və ya Vimeo ID-si müəyyən edilə bilmədi, URL-i yenidən götürməyə cəhd edin.',
    'video_still_loading' => '<strong>Gözləyin.</strong><br>Video məlumatları hələ yüklənir, bir az gözləyin və ya yenidən cəhd edin.',

    //Table field
    'table_cant_add' => 'Yeni :entity əlavə etmək olmur',
    'table_max_reached' => 'Maksimum saya (:max) çatıldı',

    // google_map
    'google_map_locate' => 'Yerimi müəyyən et',

    // File manager
    'file_manager' => 'Fayl meneceri',

    // InlineCreateOperation
    'related_entry_created_success' => 'Əlaqəli qeyd yaradıldı və seçildi.',
    'related_entry_created_error' => 'Əlaqəli qeyd yaradıla bilmədi.',
    'inline_saving' => 'Yadda saxlanılır...',

    // returned when no translations found in select inputs
    'empty_translations' => '(boş)',

    // Date & time localization for air-datepicker
    'date_time' => [
        'days' => ['Bazar', 'Bazar ertəsi', 'Çərşənbə axşamı', 'Çərşənbə', 'Cümə axşamı', 'Cümə', 'Şənbə'],
        'daysShort' => ['Baz', 'B.e', 'Ç.a', 'Çər', 'C.a', 'Cüm', 'Şən'],
        'daysMin' => ['B', 'BE', 'ÇA', 'Ç', 'CA', 'C', 'Ş'],
        'months' => ['Yanvar', 'Fevral', 'Mart', 'Aprel', 'May', 'İyun', 'İyul', 'Avqust', 'Sentyabr', 'Oktyabr', 'Noyabr', 'Dekabr'],
        'monthsShort' => ['Yan', 'Fev', 'Mar', 'Apr', 'May', 'İyn', 'İyl', 'Avq', 'Sen', 'Okt', 'Noy', 'Dek'],
        'dateFormat' => 'dd.MM.yyyy',
        'timeFormat' => 'HH:mm',
        'firstDay' => 1, // 1 = Monday
    ],

    // Quick button messages
    'quick_button_ajax_error_title' => 'Sorğu alınmadı!',
    'quick_button_ajax_error_message' => 'Sorğunuz emal edilərkən xəta baş verdi.',
    'quick_button_ajax_success_title' => 'Sorğu tamamlandı!',
    'quick_button_ajax_success_message' => 'Sorğunuz uğurla tamamlandı.',

    // translations
    'no_attributes_translated' => 'Bu qeyd :locale dilinə tərcümə edilməyib.',
    'no_attributes_translated_href_text' => 'Sahələri :locale dilindən doldur',
];
