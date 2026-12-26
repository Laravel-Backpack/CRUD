<?php

return [

    // Forms
    'save_action_save_and_list' => 'Kaydet ve öğeleri listele',
    'save_action_save_and_new' => 'Kaydet ve yeni öğe',
    'save_action_save_and_edit' => 'Bu öğeyi kaydet ve düzenle',
    'save_action_save_and_back' => 'Kaydet ve geri dön.',
    'save_action_save_and_preview' => 'Kaydet ve önizle',
    'save_action_changed_notification' => 'Kaydedildikten sonra varsayılan davranış değiştirildi.',

    // Create form
    'add' => 'Ekle',
    'back_to_all' => 'Geri Dön ',
    'cancel' => 'İptal',
    'add_a_new' => 'Yeni Ekle ',

    // Edit form
    'edit' => 'Düzenle',
    'save' => 'Kaydet',

    // Translatable models
    'edit_translations' => 'Çeviri',
    'language' => 'Dil',

    // CRUD table view
    'all' => 'Tümü ',
    'in_the_database' => 'Veritabanında',
    'list' => 'Liste',
    'reset' => 'Sıfırla',
    'actions' => 'Aksiyonlar',
    'preview' => 'Önizleme',
    'delete' => 'Sil',
    'admin' => 'Admin',
    'details_row' => 'Detaylar satırı. İstediğiniz gibi değiştirin.',
    'details_row_loading_error' => 'Ayrıntılar yüklenirken bir hata oluştu. Lütfen tekrar deneyiniz.',
    'clone' => 'Kopyala',
    'clone_success' => '<strong>Kayıt kopyalandı</strong><br>Bununla aynı bilgilere sahip yeni bir kayıt eklendi.',
    'clone_failure' => '<strong>Kopyalama başarısız</strong><br>Yeni kayıt oluşturulamadı. Lütfen tekrar deneyin.',
    'confirm_delete' => 'Evet',
    'are_you_sure' => 'Emin misiniz?',

    // Confirmation messages and bubbles
    'delete_confirm' => 'Bu öğeyi silmek istediğinizden emin misiniz?',
    'delete_confirmation_title' => 'Öğe Silindi.',
    'delete_confirmation_message' => 'Öğe başarıyla silindi.',
    'delete_confirmation_not_title' => 'Silinemedi',
    'delete_confirmation_not_message' => 'Bir hata oluştu. Öğeniz silinmemiş olabilir.',
    'delete_confirmation_not_deleted_title' => 'Silinmedi',
    'delete_confirmation_not_deleted_message' => 'Hiçbir şey olmadı. Öğeniz güvende.',

    // Bulk actions
    'bulk_no_entries_selected_title' => 'Kayıt seçilmedi',
    'bulk_no_entries_selected_message' => 'Lütfen toplu işlem gerçekleştirmek için bir veya daha fazla öğe seçin.',
    'bulk_operation_are_you_sure' => 'Bu :number kayıt üzerinde bu işlemi gerçekleştirmek istediğinizden emin misiniz?',

    // Bulk confirmation
    'bulk_delete_are_you_sure' => 'Bunları silmek istediğinizden emin misiniz? :number öğe',
    'bulk_delete_sucess_title' => 'Girdiler silindi.',
    'bulk_delete_sucess_message' => 'Öğeler silindi',
    'bulk_delete_error_title' => 'Silme başarısız',
    'bulk_delete_error_message' => 'Bir veya daha fazla öğe silinemedi',
    'bulk_clone_are_you_sure' => 'Bu :number kaydı kopyalamak istediğinizden emin misiniz?',
    'bulk_clone_sucess_title' => 'Kayıtlar kopyalandı',
    'bulk_clone_sucess_message' => ' öğe kopyalandı.',
    'bulk_clone_error_title' => 'Kopyalama başarısız',
    'bulk_clone_error_message' => 'Bir veya daha fazla kayıt oluşturulamadı. Lütfen tekrar deneyin.',

    // Ajax errors
    'ajax_error_title' => 'Hata',
    'ajax_error_text' => 'Sayfa yüklenirken hata oluştu. Lütfen sayfayı yenileyin.',

    // DataTables translation
    'emptyTable' => 'Tabloda veri yok',
    'info' => '_START_ ile _END_ arası Toplam _TOTAL_ kayıt',
    'infoEmpty' => '',
    'infoFiltered' => '(Toplam _MAX_ kayıt filtrelendi)',
    'infoPostFix' => '.',
    'thousands' => ',',
    'lengthMenu' => '_MENU_ kayıt sayfa başına',
    'loadingRecords' => 'Yükleniyor...',
    'processing' => 'İşleniyor...',
    'search' => 'Arama',
    'zeroRecords' => 'Hiçbir eşleşen kayıt bulunamadı',
    'paginate' => [
        'first' => 'İlk',
        'last' => 'Son',
        'next' => 'Sonraki',
        'previous' => 'Önceki',
    ],
    'aria' => [
        'sortAscending' => ': artan sütun sıralamak için etkinleştir',
        'sortDescending' => ': azalan sütun sıralamak için etkinleştir',
    ],
    'export' => [
        'export' => 'Dışa aktar',
        'copy' => 'Kopyala',
        'excel' => 'Excel',
        'csv' => 'CSV',
        'pdf' => 'PDF',
        'print' => 'Yazdır',
        'column_visibility' => 'Sütün görünürlüğü',
    ],
    'custom_views' => [
        'title' => 'özel görünümler',
        'title_short' => 'görünümler',
        'default' => 'varsayılan',
    ],

    // global crud - errors
    'unauthorized_access' => 'Yetkisiz erişim - bu sayfayı görmek için gerekli izinlere sahip değilsiniz.',
    'please_fix' => 'Lütfen aşağıdaki hataları düzeltin:',

    // global crud - success / error notification bubbles
    'insert_success' => 'Öğe başarıyla eklendi.',
    'update_success' => 'Öğe başarıyla değiştirildi.',

    // CRUD reorder view
    'reorder' => 'Tekrar Sırala',
    'reorder_text' => 'Sürükle&bırak olarak sırala.',
    'reorder_success_title' => 'Tamam',
    'reorder_success_message' => 'Sıralama kayıt edildi.',
    'reorder_error_title' => 'Hata',
    'reorder_error_message' => 'Sıralama kayıt edilemedi.',

    // CRUD yes/no
    'yes' => 'Evet',
    'no' => 'Hayır',

    // CRUD filters navbar view
    'filters' => 'Filtreler',
    'toggle_filters' => 'Geçiş filtreleri',
    'remove_filters' => 'Silme filtreleri',
    'apply' => 'Uygula',
    'today' => 'Bugün',
    'yesterday' => 'Dün',
    'last_7_days' => 'Son 7 gün',
    'last_30_days' => 'Son 30 gün',
    'this_month' => 'Bu ay',
    'last_month' => 'Geçen ay',
    'custom_range' => 'Özel aralık',
    'weekLabel' => 'H',

    // Fields
    'browse_uploads' => 'Yüklemelere göz atın',
    'select_all' => 'Tümünü seç',
    'unselect_all' => 'Seçimi kaldır',
    'select_files' => 'Dosyaları seç',
    'select_file' => 'Dosya seç',
    'clear' => 'Temizle',
    'page_link' => 'Sayfa linki',
    'page_link_placeholder' => 'https://ornek.com/sayfa',
    'internal_link' => 'İç link',
    'internal_link_placeholder' => 'İç sayfa slug. Örn: \'admin/sayfa\' (tırnak isareti yok) => \':url\'',
    'external_link' => 'Dış link',
    'choose_file' => 'Dosya seç',
    'new_item' => 'Yeni öğe',
    'select_entry' => 'Bir kayıt seçin',
    'select_entries' => 'Kayıtları seçin',
    'select_value_not_in_options' => 'Mevcut değer seçenekler listesinde yok.',
    'upload_multiple_files_selected' => 'Dosyalar seçildi. Kaydettikten sonra yukarıda görünecekler.',
    'upload_file_type_not_allowed' => '":extension" dosya türüne izin verilmiyor.',
    'image_file_too_big' => 'Lütfen :size bayttan küçük bir resim seçin.',
    'image_not_an_image' => '<strong>Lütfen bir resim dosyası seçin</strong><br>Seçtiğiniz dosya bir resme benzemiyor.',
    'date_picker_wrong_format' => '<strong>Hay aksi!</strong><br>Bu tarih biçimi tanınamadı, lütfen yıl, ay, gün (yyyy mm dd) sırasını kullanın.',
    'video_unknown_error' => 'Bilinmeyen bir hata oluştu, lütfen tekrar deneyin.',
    'video_invalid_url' => 'Lütfen geçerli bir YouTube veya Vimeo URL adresi girin.',
    'video_id_not_detected' => 'YouTube veya Vimeo kimliği algılanamadı, lütfen URL adresini yeniden almayı deneyin.',
    'video_still_loading' => '<strong>Lütfen bekleyin.</strong><br>Video ayrıntıları hâlâ yükleniyor, biraz bekleyin veya tekrar deneyin.',

    //Table field
    'table_cant_add' => 'Yeni :entity eklenemez',
    'table_max_reached' => 'Maksimum :max kadar',
    'google_map_locate' => 'Konumumu al',

    // File manager
    'file_manager' => 'Dosya yöneticisi',
    'related_entry_created_success' => 'İlişkili kayıt oluşturuldu ve seçildi.',
    'related_entry_created_error' => 'İlişkili kayıt oluşturulamadı.',
    'inline_saving' => 'Kaydediliyor...',
    'empty_translations' => '(boş)',
    'date_time' => [
        'days' => ['Pazar', 'Pazartesi', 'Salı', 'Çarşamba', 'Perşembe', 'Cuma', 'Cumartesi'],
        'daysShort' => ['Paz', 'Pzt', 'Sal', 'Çar', 'Per', 'Cum', 'Cmt'],
        'daysMin' => ['Pz', 'Pt', 'Sa', 'Ça', 'Pe', 'Cu', 'Ct'],
        'months' => ['Ocak', 'Şubat', 'Mart', 'Nisan', 'Mayıs', 'Haziran', 'Temmuz', 'Ağustos', 'Eylül', 'Ekim', 'Kasım', 'Aralık'],
        'monthsShort' => ['Oca', 'Şub', 'Mar', 'Nis', 'May', 'Haz', 'Tem', 'Ağu', 'Eyl', 'Eki', 'Kas', 'Ara'],
        'dateFormat' => 'dd.MM.yyyy',
        'timeFormat' => 'HH:mm',
        'firstDay' => 1, // 1 = Monday
    ],
    'quick_button_ajax_error_title' => 'İstek başarısız!',
    'quick_button_ajax_error_message' => 'İsteğiniz işlenirken bir hata oluştu.',
    'quick_button_ajax_success_title' => 'İstek tamamlandı!',
    'quick_button_ajax_success_message' => 'İsteğiniz başarıyla tamamlandı.',
    'no_attributes_translated' => 'Bu kayıt :locale diline çevrilmemiş.',
    'no_attributes_translated_href_text' => 'Alanları :locale dilinden doldur',

];
