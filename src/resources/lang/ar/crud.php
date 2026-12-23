<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Backpack Crud Language Lines - Arabic
    |--------------------------------------------------------------------------
    |
    | The following language lines are used by the CRUD interface.
    | You are free to change them to anything
    | you want to customize your views to better match your application.
    |
    | Author: https://github.com/allam2002
    | Updating: https://github.com/EGYWEB-Mohamed
    |
    */

    // Forms
    'save_action_save_and_list' => 'حفظ وعرض العناصر',
    'save_action_save_and_new' => 'حفظ وإضافة عنصر جديد',
    'save_action_save_and_edit' => 'حفظ وتحرير هذا العنصر',
    'save_action_save_and_back' => 'حفظ و العودة',
    'save_action_save_and_preview' => 'حفظ و معاينة',
    'save_action_changed_notification' => 'تم تغيير السلوك الافتراضي بعد الحفظ.',

    // Create form
    'add' => 'إضافة',
    'back_to_all' => 'العودة إلى الكل ',
    'cancel' => 'إلغاء',
    'add_a_new' => 'أضف جديد ',

    // Edit form
    'edit' => 'تعديل',
    'save' => 'حفظ',

    // Translatable models
    'edit_translations' => 'ترجمة',
    'language' => 'لغة',

    // CRUD table view
    'all' => 'الكل ',
    'in_the_database' => 'في قاعدة البيانات',
    'list' => 'قائمة',
    'reset' => 'إعادة ضبط',
    'actions' => 'إجراءات',
    'preview' => 'معاينة',
    'delete' => 'حذف',
    'admin' => 'مسؤول',
    'details_row' => 'هذا هو صف التفاصيل, قم بتعديلة من فضلك. ',
    'details_row_loading_error' => 'حدث خطأ أثناء تحميل التفاصيل, حاول مرة اخري. ',
    'clone' => 'استنساخ',
    'clone_success' => '<strong>تم الاستنساخ</strong><br>تمت إضافة نسخة جديد ، بنفس المعلومات مثل هذا الصف.',
    'clone_failure' => '<strong>فشل الاستنساخ</strong><br>لا يمكن إنشاء نسخة جديد. ',

    // Confirmation messages and bubbles
    'delete_confirm' => 'هل أنت متأكد أنك تريد حذف هذا العنصر؟',
    'delete_confirmation_title' => 'تم حذف العنصر',
    'delete_confirmation_message' => 'تم حذف العنصر بنجاح.',
    'delete_confirmation_not_title' => 'لم يتم حذفه',
    'delete_confirmation_not_message' => 'هناك خطأ, العنصر ربما لم يتم حذفة. ',
    'delete_confirmation_not_deleted_title' => 'غير محذوف',
    'delete_confirmation_not_deleted_message' => 'لم يحدث شيء, العنصر بأمان. ',

    // Bulk actions
    'bulk_no_entries_selected_title' => 'لم يتم تحديد العناصر',
    'bulk_no_entries_selected_message' => 'الرجاء تحديد عنصر واحد أو أكثر لتنفيذ إجراء جماعي عليهم.',
    'bulk_operation_are_you_sure' => 'هل أنت متأكد أنك تريد تنفيذ هذا الإجراء على الإدخالات المحددة (:number)؟',

    // Bulk delete
    'bulk_delete_are_you_sure' => 'هل أنت متأكد أنك تريد حذف عدد :number عناصر؟',
    'bulk_delete_sucess_title' => 'تم حذف المدخل',
    'bulk_delete_sucess_message' => ' من العناصر تم حذفها',
    'bulk_delete_error_title' => 'فشل الحذف',
    'bulk_delete_error_message' => 'تعذر حذف عنصر أو أكثر',

    // Bulk clone
    'bulk_clone_are_you_sure' => 'هل أنت متأكد من أنك تريد استنساخ هذه الإدخالات وعددها :number؟',
    'bulk_clone_sucess_title' => 'إدخالات مستنسخة',
    'bulk_clone_sucess_message' => ' تم استنساخ العناصر.',
    'bulk_clone_error_title' => 'فشل الاستنساخ',
    'bulk_clone_error_message' => 'تعذر إنشاء إدخال أو أكثر. ',

    // Ajax errors
    'ajax_error_title' => 'خطأ',
    'ajax_error_text' => 'خطأ في تحميل الصفحة. ',

    // DataTables translation
    'emptyTable' => 'لا توجد بيانات متوفرة في الجدول',
    'info' => 'إظهار _START_ إلى _END_ من _TOTAL_ من الإدخالات',
    'infoEmpty' => 'لا توجد إدخالات',
    'infoFiltered' => '(تمت تصفيته من إجمالي إدخالات _MAX_)',
    'infoPostFix' => '.',
    'thousands' => ',',
    'lengthMenu' => '_MENU_ إدخالات لكل صفحة',
    'loadingRecords' => 'تحميل...',
    'processing' => 'معالجة...',
    'search' => 'بحث',
    'zeroRecords' => 'لم يتم العثور على إدخالات مطابقة',
    'paginate' => [
        'first' => 'أولاً',
        'last' => 'الاخير',
        'next' => 'التالي',
        'previous' => 'سابق',
    ],
    'aria' => [
        'sortAscending' => ': تفعيل لفرز العمود تصاعديا',
        'sortDescending' => ': تفعيل لفرز العمود تنازلياً',
    ],
    'export' => [
        'export' => 'تصدير',
        'copy' => 'نسخ',
        'excel' => 'اكسل',
        'csv' => 'CSV',
        'pdf' => 'بي دي إف',
        'print' => 'طباعة',
        'column_visibility' => 'الاعمد الظاهرة',
    ],

    'custom_views' => [
        'title' => 'طرق عرض مخصصة',
        'title_short' => 'طرق العرض',
        'default' => 'افتراضي',
    ],

    // global crud - errors
    'unauthorized_access' => 'وصول غير مصرح به - ليس لديك الأذونات اللازمة لرؤية هذه الصفحة.',
    'please_fix' => 'يرجى تصحيح الأخطاء التالية:',

    // global crud - success / error notification bubbles
    'insert_success' => 'تمت إضافة العنصر بنجاح.',
    'update_success' => 'تم تعديل العنصر بنجاح.',

    // CRUD reorder view
    'reorder' => 'إعادة ترتيب',
    'reorder_text' => 'استخدم السحب',
    'reorder_success_title' => 'تم',
    'reorder_success_message' => 'تم حفظ الترتيب.',
    'reorder_error_title' => 'خطأ',
    'reorder_error_message' => 'لم يتم حفظ الترتيب.',

    // CRUD yes/no
    'yes' => 'نعم',
    'no' => 'لا',

    // CRUD filters navbar view
    'filters' => 'الفلاتر',
    'toggle_filters' => 'تبديل الفلاتر',
    'remove_filters' => 'إزالة الفلاتر',
    'apply' => 'تطبيق',

    //filters language strings
    'today' => 'اليوم',
    'yesterday' => 'أمس',
    'last_7_days' => 'اخر 7 ايام',
    'last_30_days' => 'آخر 30 يومًا',
    'this_month' => 'هذا الشهر',
    'last_month' => 'الشهر الماضي',
    'custom_range' => 'نطاق مخصص',
    'weekLabel' => 'أسب',

    // Fields
    'browse_uploads' => 'تصفح التحميلات',
    'select_all' => 'اختر الكل',
    'unselect_all' => 'إلغاء اختيار الكل',
    'select_files' => 'اختر الملفات',
    'select_file' => 'حدد الملف',
    'clear' => 'تهيئة',
    'page_link' => 'رابط الصفحة',
    'page_link_placeholder' => 'http://example.com/your-desired-page',
    'internal_link' => 'ارتباط داخلي',
    'internal_link_placeholder' => 'رابط داخلي. مثال: \'admin/page\' (بدون علامات التنصيص) للرابط \':url\'',
    'external_link' => 'رابط خارجي',
    'choose_file' => 'اختر ملف',
    'new_item' => 'عنصر جديد',
    'select_entry' => 'حدد إدخالاً',
    'select_entries' => 'حدد الإدخالات',
    'select_value_not_in_options' => 'القيمة الحالية غير متوفرة في قائمة الخيارات.',
    'upload_multiple_files_selected' => 'تم تحديد الملفات. بعد الحفظ، ستظهر في الأعلى.',
    'upload_file_type_not_allowed' => 'نوع الملف ":extension" غير مسموح به.',
    'image_file_too_big' => 'يرجى اختيار صورة حجمها أقل من :size بايت.',
    'image_not_an_image' => '<strong>يرجى اختيار ملف صورة</strong><br>الملف الذي اخترته لا يبدو أنه صورة.',
    'date_picker_wrong_format' => '<strong>عذرًا!</strong><br>لم نتعرف على صيغة هذا التاريخ، يرجى التأكد من أنه بالصيغة yyyy mm dd.',
    'video_unknown_error' => 'حدث خطأ غير معروف، يرجى المحاولة مرة أخرى.',
    'video_invalid_url' => 'يرجى إدخال رابط YouTube أو Vimeo صالح.',
    'video_id_not_detected' => 'تعذر العثور على معرّف YouTube أو Vimeo، يرجى محاولة نسخ الرابط مرة أخرى.',
    'video_still_loading' => '<strong>يرجى الانتظار.</strong><br>لا تزال تفاصيل الفيديو قيد التحميل، يرجى الانتظار لحظة أو المحاولة مرة أخرى.',

    //Table field
    'table_cant_add' => 'لا يمكن إضافة :entity',
    'table_max_reached' => 'وصلت للحد الاقصي :max',

    // google_map
    'google_map_locate' => 'احصل على موقعي',

    // File manager
    'file_manager' => 'مدير الملفات',

    // InlineCreateOperation
    'related_entry_created_success' => 'تم إنشاء المدخل واختياره.',
    'related_entry_created_error' => 'تعذر إنشاء الإدخال.',
    'inline_saving' => 'جاري الحفظ...',

    // returned when no translations found in select inputs
    'empty_translations' => '(فارغ)',

    // The pivot selector required validation message
    'pivot_selector_required_validation_message' => 'الحقل المحوري مطلوب.',

    // Date & time localization for air-datepicker
    'date_time' => [
        'days' => ['الأحد', 'الاثنين', 'الثلاثاء', 'الأربعاء', 'الخميس', 'الجمعة', 'السبت'],
        'daysShort' => ['أحد', 'اثنين', 'ثلاثاء', 'أربعاء', 'خميس', 'جمعة', 'سبت'],
        'daysMin' => ['ح', 'ن', 'ث', 'ر', 'خ', 'ج', 'س'],
        'months' => ['يناير', 'فبراير', 'مارس', 'أبريل', 'مايو', 'يونيو', 'يوليو', 'أغسطس', 'سبتمبر', 'أكتوبر', 'نوفمبر', 'ديسمبر'],
        'monthsShort' => ['يناير', 'فبراير', 'مارس', 'أبريل', 'مايو', 'يونيو', 'يوليو', 'أغسطس', 'سبتمبر', 'أكتوبر', 'نوفمبر', 'ديسمبر'],
        'dateFormat' => 'dd/MM/yyyy',
        'timeFormat' => 'hh:mm aa',
        'firstDay' => 0, // 0 = Sunday
    ],

    // Quick button messages
    'quick_button_ajax_error_title' => 'فشل الطلب!',
    'quick_button_ajax_error_message' => 'حدث خطأ أثناء معالجة طلبك.',
    'quick_button_ajax_success_title' => 'اكتمل الطلب!',
    'quick_button_ajax_success_message' => 'تم تنفيذ طلبك بنجاح.',

    // translations
    'no_attributes_translated' => 'هذا الإدخال غير مترجم إلى :locale.',
    'no_attributes_translated_href_text' => 'تعبئة الحقول من :locale',
];
