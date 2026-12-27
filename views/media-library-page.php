<?php
if (!defined('ABSPATH')) {
    exit;
}

$drive = new Olama_Media_Drive();
$refresh_token = $settings['refresh_token'] ?? '';
$can_videos = current_user_can('manage_options') || current_user_can('olama_media_videos');
$can_coverage = current_user_can('manage_options') || current_user_can('olama_media_coverage');
$can_administer = current_user_can('manage_options') || current_user_can('olama_media_drive_settings');
$drive_upload_enabled = Olama_Media_Feature_Flags::enabled(Olama_Media_Feature_Flags::DRIVE_UPLOAD);
$drive_sync_enabled = Olama_Media_Feature_Flags::enabled(Olama_Media_Feature_Flags::DRIVE_SYNC);
$drive_connected = !empty($drive_auth_health['is_configured']) && !empty($drive_auth_health['has_refresh_token']) && !empty($drive_auth_health['can_refresh']);
?>

<div class="wrap academy-media-library-wrap olama-media-library-wrap<?php echo $can_administer ? '' : ' olama-upload-only'; ?>" dir="rtl">
    <header class="olama-library-header">
        <div class="olama-library-identity"><span class="olama-library-mark dashicons dashicons-format-video" aria-hidden="true"></span><div>
            <span class="olama-library-eyebrow">OLAMA / MEDIA LIBRARY</span>
            <h1><?php esc_html_e('مكتبة الوسائط', 'olama-media-library'); ?></h1>
            <p><?php esc_html_e('كل درس، وفيديوهاته. مساحة واحدة لتنظيم المحتوى ومراجعته.', 'olama-media-library'); ?></p>
        </div></div>
        <div class="olama-header-connection <?php echo $drive_connected ? 'is-connected' : 'needs-connection'; ?>"><span class="dashicons dashicons-cloud" aria-hidden="true"></span><div><strong>Google Drive</strong><span><?php echo esc_html($drive_connected ? __('الاتصال جاهز', 'olama-media-library') : __('يتطلب التحقق من الاتصال', 'olama-media-library')); ?></span></div></div>
    </header>

    <h2 class="nav-tab-wrapper">
        <?php if ($can_videos) : ?><a href="#library" class="nav-tab nav-tab-active" data-tab="library"><span class="dashicons dashicons-video-alt3" aria-hidden="true"></span><?php esc_html_e('الفيديوهات', 'olama-media-library'); ?></a><?php endif; ?>
        <?php if ($can_coverage) : ?><a href="#coverage" class="nav-tab" data-tab="coverage"><span class="dashicons dashicons-chart-bar" aria-hidden="true"></span><?php esc_html_e('تغطية المنهج', 'olama-media-library'); ?></a><?php endif; ?>
        <?php if ($can_administer) : ?><a href="#settings" class="nav-tab" data-tab="settings"><span class="dashicons dashicons-admin-generic" aria-hidden="true"></span><?php esc_html_e('إعدادات Drive', 'olama-media-library'); ?></a><?php endif; ?>
    </h2>

    <?php if ($can_videos) : ?>
    <section id="tab-library" class="olama-media-tab active">
        <?php if (Olama_Media_Feature_Flags::phase_zero_active()) : ?>
            <div class="notice notice-warning inline">
                <p><?php esc_html_e('رفع الفيديوهات ومزامنة Drive معطلان حالياً. يمكن للمسؤول تفعيل الميزات المطلوبة من إعدادات Drive.', 'olama-media-library'); ?></p>
            </div>
        <?php endif; ?>
        <?php if (empty($drive_auth_health['is_configured']) || empty($drive_auth_health['has_refresh_token']) || empty($drive_auth_health['can_refresh'])) : ?>
            <div class="notice notice-error inline olama-drive-auth-warning">
                <p>
                    <strong><?php esc_html_e('تنبيه:', 'olama-media-library'); ?></strong>
                    <?php esc_html_e('اتصال Google Drive غير مكتمل. لن تنجح عملية رفع الفيديوهات حتى تتم إعادة المصادقة.', 'olama-media-library'); ?>
                    <?php if ($can_administer) : ?><a href="#settings" class="button button-small nav-tab-jump" data-tab="settings"><?php esc_html_e('إعدادات Drive', 'olama-media-library'); ?></a><?php endif; ?>
                </p>
            </div>
        <?php endif; ?>

        <div class="olama-filter-card">
        <div class="olama-card-heading"><div><span class="olama-library-eyebrow"><?php esc_html_e('مساحة المنهج', 'olama-media-library'); ?></span><h2><?php esc_html_e('اختر المنهج للبدء', 'olama-media-library'); ?></h2></div><span class="olama-card-hint"><?php esc_html_e('تحميل الدروس لا يفحص Google Drive', 'olama-media-library'); ?></span></div>
        <div class="olama-media-toolbar">
            <label>
                <span><?php esc_html_e('السنة الدراسية', 'olama-media-library'); ?></span>
                <select id="filter-year-id">
                    <?php foreach ($years as $year) : ?>
                        <option value="<?php echo esc_attr($year->id); ?>" <?php selected($active_year->id ?? 0, $year->id); ?>>
                            <?php echo esc_html($year->year_name); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>

            <label>
                <span><?php esc_html_e('الفصل', 'olama-media-library'); ?></span>
                <select id="filter-semester">
                    <?php foreach ($semesters as $semester) : ?>
                        <option value="<?php echo esc_attr($semester->id); ?>" <?php selected($active_semester->id ?? 0, $semester->id); ?>>
                            <?php echo esc_html($semester->semester_name); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>

            <label>
                <span><?php esc_html_e('الصف', 'olama-media-library'); ?></span>
                <select id="filter-grade">
                    <option value=""><?php esc_html_e('-- اختر الصف --', 'olama-media-library'); ?></option>
                    <?php foreach ($grades as $grade) : ?>
                        <option value="<?php echo esc_attr($grade->id); ?>"><?php echo esc_html($grade->grade_name); ?></option>
                    <?php endforeach; ?>
                </select>
            </label>

            <label>
                <span><?php esc_html_e('المادة', 'olama-media-library'); ?></span>
                <select id="filter-subject" disabled>
                    <option value=""><?php esc_html_e('-- اختر المادة --', 'olama-media-library'); ?></option>
                </select>
            </label>

            <button type="button" id="btn-load-curriculum" class="button button-primary"><?php esc_html_e('تحميل المنهاج', 'olama-media-library'); ?></button>
        </div>
        </div>

        <div id="olama-curriculum-stats" class="olama-curriculum-stats" hidden aria-live="polite">
            <?php foreach (array('lessons'=>array('dashicons-welcome-learn-more', 'دروس المنهج'), 'covered'=>array('dashicons-video-alt3', 'دروس لها فيديو'), 'pending'=>array('dashicons-clock', 'فيديوهات بانتظار الاعتماد'), 'approved'=>array('dashicons-yes-alt', 'فيديوهات معتمدة')) as $metric => $definition) : ?>
            <div class="olama-stat-card olama-stat-<?php echo esc_attr($metric); ?>"><span class="dashicons <?php echo esc_attr($definition[0]); ?>" aria-hidden="true"></span><div><strong data-library-stat="<?php echo esc_attr($metric); ?>">—</strong><span><?php echo esc_html__($definition[1], 'olama-media-library'); ?></span></div></div>
            <?php endforeach; ?>
        </div>

        <div class="olama-drive-controls">
        <div class="olama-binding-bar" aria-live="polite">
            <span class="olama-binding-icon dashicons dashicons-category" aria-hidden="true"></span><div><strong><?php esc_html_e('مجلد المادة في Drive', 'olama-media-library'); ?></strong><p id="olama-binding-label"><?php esc_html_e('اختر المنهج ثم حمّل الدروس لعرض الربط.', 'olama-media-library'); ?></p></div>
            <?php if ($can_administer) : ?><button type="button" class="button" id="btn-select-drive-folder" disabled><?php esc_html_e('اختيار / تغيير المجلد', 'olama-media-library'); ?></button><?php endif; ?>
        </div>
        <?php if (!$drive_sync_enabled) : ?>
            <div class="notice notice-warning inline"><p><?php esc_html_e('المزامنة واختيار الفيديوهات من Drive معطلان حالياً.', 'olama-media-library'); ?>
            <?php if ($can_administer) : ?><a href="#settings" class="button button-small nav-tab-jump" data-tab="settings"><?php esc_html_e('تفعيل من إعدادات Drive', 'olama-media-library'); ?></a><?php else : ?><?php esc_html_e('اطلب من المسؤول تفعيلهما من إعدادات Drive.', 'olama-media-library'); ?><?php endif; ?></p></div>
        <?php endif; ?>
        <?php if (!$drive_upload_enabled) : ?>
            <div class="notice notice-warning inline"><p><?php esc_html_e('رفع الفيديوهات معطل حالياً.', 'olama-media-library'); ?>
            <?php if ($can_administer) : ?><a href="#settings" class="button button-small nav-tab-jump" data-tab="settings"><?php esc_html_e('تفعيل من إعدادات Drive', 'olama-media-library'); ?></a><?php else : ?><?php esc_html_e('اطلب من المسؤول تفعيله من إعدادات Drive.', 'olama-media-library'); ?><?php endif; ?></p></div>
        <?php endif; ?>
        <?php if ($can_administer) : ?>
            <div class="olama-drive-sync-bar">
                <div>
                    <strong><?php esc_html_e('مزامنة Google Drive', 'olama-media-library'); ?></strong>
                    <span><?php esc_html_e('يفحص المجلد المرتبط ويضيف المطابقات المؤكدة بانتظار الاعتماد. استخدم «اختر من Drive» لبقية الفيديوهات.', 'olama-media-library'); ?></span>
                </div>
                <button type="button" id="btn-v2-sync-now" class="button button-primary" <?php disabled(!$drive_sync_enabled); ?>><?php esc_html_e('فحص ومزامنة', 'olama-media-library'); ?></button>
            </div>
        <?php endif; ?>

        </div>
        <details class="olama-upload-monitor" id="olama-upload-monitor">
            <summary><span class="dashicons dashicons-upload" aria-hidden="true"></span><strong><?php esc_html_e('عمليات الرفع الحالية', 'olama-media-library'); ?></strong><span id="olama-upload-monitor-caption"><?php esc_html_e('لا توجد عمليات جارية', 'olama-media-library'); ?></span></summary>
            <div class="olama-upload-monitor-header">
                <label>
                    <input type="checkbox" id="olama-upload-debug-toggle">
                    <?php esc_html_e('إظهار تفاصيل التشخيص', 'olama-media-library'); ?>
                </label>
            </div>
            <div id="olama-upload-monitor-list" class="olama-upload-monitor-list">
                <p class="description"><?php esc_html_e('لا توجد عمليات رفع نشطة حالياً.', 'olama-media-library'); ?></p>
            </div>
        </details>

        <div id="olama-v2-auto-sync-status" class="notice notice-info inline" hidden><p></p></div>
        <section id="olama-subject-workflow" class="olama-media-panel olama-subject-workflow" hidden aria-labelledby="olama-workflow-title">
            <div class="olama-workflow-summary"><div><h2 id="olama-workflow-title"></h2><p id="olama-workflow-description"></p><small id="olama-workflow-date"></small></div>
                <div class="olama-workflow-actions"><button type="button" class="button" id="btn-workflow-folder">اختيار / إنشاء مجلد المادة</button><button type="button" class="button" id="btn-workflow-upload">انتقل إلى الدروس للرفع</button><button type="button" class="button" id="btn-workflow-retry">إعادة الفحص</button></div>
            </div>
            <?php if ($can_administer) : ?>
            <div id="olama-workflow-inbox" hidden>
                <div class="olama-inbox-heading"><div><h3>ملفات تحتاج قرارًا</h3><p>اختر الدرس ثم اربط الفيديو، أو تجاهله. يمكنك إكمال البقية لاحقًا.</p></div><button type="button" class="button button-primary" id="btn-workflow-apply">ربط المحدد</button></div>
                <div id="workflow-confirm" class="olama-inbox-confirm" hidden><strong>تأكيد تصحيح الربط</strong><p>ستُنقل الفيديوهات التالية إلى الدروس المختارة وتعود بانتظار الاعتماد.</p><ul id="workflow-confirm-items"></ul><button type="button" class="button button-primary" id="workflow-confirm-apply">تأكيد التصحيح</button><button type="button" class="button" id="workflow-confirm-cancel">إلغاء</button></div>
                <div class="olama-inbox-scroll"><table class="wp-list-table widefat striped olama-inbox-table"><thead><tr><th><input type="checkbox" id="workflow-select-page" aria-label="تحديد ملفات الصفحة"></th><th>الفيديو</th><th>الحالة</th><th>الدرس والجزء</th><th>الإجراء</th></tr></thead><tbody id="olama-workflow-items"></tbody></table></div>
                <div class="olama-inbox-pagination"><button type="button" class="button" id="workflow-prev">السابق</button><span id="workflow-page-label"></span><button type="button" class="button" id="workflow-next">التالي</button></div>
            </div>
            <?php endif; ?>
        </section>
        <div id="curriculum-container" class="olama-media-lessons">
            <div class="olama-library-empty"><span class="dashicons dashicons-playlist-video" aria-hidden="true"></span><h2><?php esc_html_e('محتوى دروسك يبدأ من هنا', 'olama-media-library'); ?></h2><p><?php esc_html_e('اختر الصف والمادة أعلاه، ثم اضغط «تحميل المنهاج» لرفع الفيديوهات أو ربطها من Drive.', 'olama-media-library'); ?></p></div>
        </div>


    </section>

    <?php endif; ?>
    <?php if ($can_coverage) : ?>
    <section id="tab-coverage" class="olama-media-tab">
        <div class="olama-media-panel">
            <h2><?php esc_html_e('تقرير تغطية المنهج', 'olama-media-library'); ?></h2>
            <p><?php esc_html_e('Track uploaded and missing lesson videos across the complete curriculum.', 'olama-media-library'); ?></p>
            <div class="olama-media-toolbar olama-coverage-toolbar">
                <label><span><?php esc_html_e('السنة الدراسية', 'olama-media-library'); ?></span>
                    <select id="coverage-year">
                        <?php foreach ($years as $year) : ?>
                            <option value="<?php echo esc_attr($year->id); ?>" <?php selected($active_year->id ?? 0, $year->id); ?>><?php echo esc_html($year->year_name); ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label><span><?php esc_html_e('الفصل الدراسي', 'olama-media-library'); ?></span>
                    <select id="coverage-semester">
                        <?php foreach ($semesters as $semester) : ?>
                            <option value="<?php echo esc_attr($semester->id); ?>" <?php selected($active_semester->id ?? 0, $semester->id); ?>><?php echo esc_html($semester->semester_name); ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label><span><?php esc_html_e('الصف', 'olama-media-library'); ?></span>
                    <select id="coverage-grade"><option value=""><?php esc_html_e('جميع الصفوف', 'olama-media-library'); ?></option>
                        <?php foreach ($grades as $grade) : ?><option value="<?php echo esc_attr($grade->id); ?>"><?php echo esc_html($grade->grade_name); ?></option><?php endforeach; ?>
                    </select>
                </label>
                <label><span><?php esc_html_e('المادة', 'olama-media-library'); ?></span>
                    <select id="coverage-subject" disabled><option value=""><?php esc_html_e('جميع المواد', 'olama-media-library'); ?></option></select>
                </label>
                <button type="button" id="btn-load-coverage" class="button button-primary"><?php esc_html_e('عرض التقرير', 'olama-media-library'); ?></button>
            </div>
            <div id="coverage-report"><div class="notice notice-info inline"><p><?php esc_html_e('اختر نطاق التقرير ثم اضغط «عرض التقرير» لمعرفة الدروس التي لها فيديوهات.', 'olama-media-library'); ?></p></div></div>
        </div>
    </section>

    <?php endif; ?>
    <?php if ($can_administer) : ?>
    <section id="tab-settings" class="olama-media-tab">
        <div class="olama-media-panel">
            <div class="olama-card-heading"><div><span class="olama-library-eyebrow">GOOGLE DRIVE</span><h2><?php esc_html_e('إعدادات الاتصال والرفع', 'olama-media-library'); ?></h2><p class="description"><?php esc_html_e('تحكّم في اتصال مكتبتك، وميزات المزامنة، وطريقة رفع الفيديوهات.', 'olama-media-library'); ?></p></div><span class="olama-settings-icon dashicons dashicons-cloud" aria-hidden="true"></span></div>
            <form id="drive-settings-form">
                <input type="hidden" name="drive_features_present" value="1">
                <fieldset class="olama-drive-feature-settings">
                    <legend><strong><?php esc_html_e('تشغيل ميزات Google Drive', 'olama-media-library'); ?></strong></legend>
                    <?php foreach (array(
                        Olama_Media_Feature_Flags::DRIVE_SYNC => __('تفعيل المزامنة واختيار الفيديوهات من Drive', 'olama-media-library'),
                        Olama_Media_Feature_Flags::DRIVE_UPLOAD => __('تفعيل رفع الفيديوهات إلى Drive', 'olama-media-library'),
                    ) as $feature => $feature_label) : ?>
                        <p><label><input type="checkbox" name="<?php echo esc_attr($feature . '_enabled'); ?>" value="1" <?php checked(Olama_Media_Feature_Flags::enabled($feature)); ?> <?php disabled(Olama_Media_Feature_Flags::is_overridden($feature)); ?>> <?php echo esc_html($feature_label); ?></label>
                        <?php if (Olama_Media_Feature_Flags::is_overridden($feature)) : ?><br><span class="description"><?php esc_html_e('هذا الإعداد محدد برمجياً في إعدادات الموقع ولا يمكن تغييره من الشاشة. يمكن لمسؤول الموقع إزالة التعريف البرمجي للتحكم به من هنا.', 'olama-media-library'); ?></span><?php endif; ?></p>
                    <?php endforeach; ?>
                    <p class="description"><?php esc_html_e('فعّل الميزات المطلوبة ثم اضغط حفظ. تفعيل المزامنة لا يغيّر الملفات أو صلاحيات مشاركتها في Drive.', 'olama-media-library'); ?></p>
                </fieldset>
                <table class="form-table olama-settings-fields">
                    <tr>
                        <th><label for="client_id"><?php esc_html_e('Client ID', 'olama-media-library'); ?></label></th>
                        <td><input type="text" id="client_id" name="client_id" value="<?php echo esc_attr($settings['client_id'] ?? ''); ?>" class="large-text"></td>
                    </tr>
                    <tr>
                        <th><label for="client_secret"><?php esc_html_e('Client Secret', 'olama-media-library'); ?></label></th>
                        <td><input type="password" id="client_secret" name="client_secret" value="<?php echo esc_attr($settings['client_secret'] ?? ''); ?>" class="large-text" autocomplete="new-password"></td>
                    </tr>
                    <tr>
                        <th><?php esc_html_e('Redirect URI', 'olama-media-library'); ?></th>
                        <td><input type="text" readonly onclick="this.select()" class="large-text" value="<?php echo esc_attr(admin_url('admin.php?page=academy-media-library')); ?>"></td>
                    </tr>
                    <tr>
                        <th><label for="root_folder_id"><?php esc_html_e('Root Folder ID', 'olama-media-library'); ?></label></th>
                        <td><input type="text" id="root_folder_id" name="root_folder_id" value="<?php echo esc_attr($settings['root_folder_id'] ?? ''); ?>" class="regular-text"></td>
                    </tr>
                    <tr>
                        <th><label for="max_file_size"><?php esc_html_e('الحد الأقصى لحجم الفيديو (MB)', 'olama-media-library'); ?></label></th>
                        <td><input type="number" id="max_file_size" name="max_file_size" value="<?php echo esc_attr($settings['max_file_size'] ?? 2048); ?>" class="small-text"></td>
                    </tr>
                    <tr>
                        <th><label for="upload_transport_mode"><?php esc_html_e('طريقة رفع الفيديوهات', 'olama-media-library'); ?></label></th>
                        <td>
                            <?php $transport_mode = $settings['olama_media_upload_transport_mode'] ?? $settings['upload_transport_mode'] ?? 'auto'; ?>
                            <select id="olama_media_upload_transport_mode" name="olama_media_upload_transport_mode">
                                <option value="wordpress_streamed" <?php selected($transport_mode, 'wordpress_streamed'); ?>><?php esc_html_e('الرفع عبر WordPress — الوضع المستقر الحالي', 'olama-media-library'); ?></option>
                                <option value="direct_google" <?php selected($transport_mode, 'direct_google'); ?>><?php esc_html_e('الرفع المباشر إلى Google Drive — أسرع للملفات الكبيرة', 'olama-media-library'); ?></option>
                                <option value="auto" <?php selected($transport_mode, 'auto'); ?>><?php esc_html_e('تلقائي — استخدم الرفع المباشر للملفات الكبيرة والرفع العادي للملفات الصغيرة', 'olama-media-library'); ?></option>
                            </select>
                            <p class="description"><?php esc_html_e('عند تفعيل الرفع المباشر، يتم رفع الفيديو من جهاز المستخدم إلى Google Drive مباشرة بدون مرور ملف الفيديو عبر خادم الموقع. يبقى WordPress مسؤولاً عن الصلاحيات، ربط الفيديو بالدرس، وحفظ بيانات الملف.', 'olama-media-library'); ?></p>
                            <p class="description"><strong><?php esc_html_e('تنبيه:', 'olama-media-library'); ?></strong> <?php esc_html_e('يتطلب الرفع المباشر اتصال Google Drive صالحاً. في حال فشل الرفع المباشر يمكن الرجوع إلى الرفع عبر WordPress.', 'olama-media-library'); ?></p>
                        </td>
                    </tr>
                    <tr>
                        <th><label for="olama_media_direct_upload_threshold_mb"><?php esc_html_e('بدء الرفع المباشر من حجم (MB)', 'olama-media-library'); ?></label></th>
                        <td><input type="number" id="olama_media_direct_upload_threshold_mb" name="olama_media_direct_upload_threshold_mb" value="<?php echo esc_attr($settings['olama_media_direct_upload_threshold_mb'] ?? $settings['direct_upload_threshold_mb'] ?? 20); ?>" class="small-text" min="1"></td>
                    </tr>
                    <tr>
                        <th><label for="olama_media_direct_chunk_size_mb"><?php esc_html_e('حجم جزء الرفع المباشر (MB)', 'olama-media-library'); ?></label></th>
                        <td>
                            <input type="number" id="olama_media_direct_chunk_size_mb" name="olama_media_direct_chunk_size_mb" value="<?php echo esc_attr($settings['olama_media_direct_chunk_size_mb'] ?? 16); ?>" class="small-text" min="1">
                            <p class="description"><?php esc_html_e('يتم تقريب حجم أجزاء الرفع المباشر داخلياً إلى مضاعفات 256 KB حسب متطلبات Google Drive.', 'olama-media-library'); ?></p>
                        </td>
                    </tr>
                </table>
                <p class="submit">
                    <button type="submit" class="button button-primary"><?php esc_html_e('حفظ', 'olama-media-library'); ?></button>
                    <button type="button" id="btn-test-connection" class="button"><?php esc_html_e('فحص الاتصال', 'olama-media-library'); ?></button>
                    <span id="settings-status"></span>
                </p>
            </form>

            <?php if (!empty($settings['client_id']) && !empty($settings['client_secret'])) : ?>
                <p>
                    <a class="button" href="<?php echo esc_url($drive->get_auth_url()); ?>">
                        <?php echo $refresh_token ? esc_html__('إعادة المصادقة مع Google', 'olama-media-library') : esc_html__('المصادقة مع Google', 'olama-media-library'); ?>
                    </a>
                    <?php if ($refresh_token) : ?>
                        <span class="olama-media-ok"><?php esc_html_e('بيانات الربط محفوظة.', 'olama-media-library'); ?></span>
                    <?php endif; ?>
                </p>
            <?php endif; ?>
        </div>

    <section id="tab-link-check" class="olama-maintenance-area olama-link-check-tab">
        <p><?php esc_html_e('للعمل اليومي استخدم الرفع واختيار الفيديوهات من شاشة المنهج. هذه الأدوات مخصصة لإصلاح الربط والترحيل بواسطة المسؤول.', 'olama-media-library'); ?></p>
        <details class="olama-repair-tools"><summary><?php esc_html_e('أدوات الصيانة والترحيل القديمة', 'olama-media-library'); ?></summary>
        <?php if ($can_administer) : ?>
            <div id="olama-v2-review-panel" class="olama-media-panel olama-review-panel" hidden>
                <div class="olama-v2-heading">
                    <div>
                        <h2><?php esc_html_e('فيديوهات بانتظار المراجعة', 'olama-media-library'); ?></h2>
                        <p class="description"><?php esc_html_e('راجع الفيديوهات المرتبطة بالدروس ثم اعتمدها أو ارفضها.', 'olama-media-library'); ?></p>
                    </div>
                    <button type="button" class="button" id="btn-v2-review-refresh"><?php esc_html_e('تحديث', 'olama-media-library'); ?></button>
                </div>
                <table class="wp-list-table widefat striped"><thead><tr>
                    <th><?php esc_html_e('ملف Drive', 'olama-media-library'); ?></th><th><?php esc_html_e('المسار', 'olama-media-library'); ?></th>
                    <th><?php esc_html_e('الدرس المقترح', 'olama-media-library'); ?></th><th><?php esc_html_e('الوحدة', 'olama-media-library'); ?></th>
                    <th><?php esc_html_e('الجزء', 'olama-media-library'); ?></th><th><?php esc_html_e('الثقة', 'olama-media-library'); ?></th><th><?php esc_html_e('الإجراءات', 'olama-media-library'); ?></th>
                </tr></thead><tbody id="v2-review-body"><tr><td colspan="7">-</td></tr></tbody></table>
            </div>
        <?php endif; ?>
        <div class="olama-link-check-hero">
            <div>
                <span class="olama-eyebrow"><?php esc_html_e('مراجعة آمنة خطوة بخطوة', 'olama-media-library'); ?></span>
                <h2><?php esc_html_e('فحص وربط فيديوهات Google Drive', 'olama-media-library'); ?></h2>
                <p><?php esc_html_e('اختر نطاق المنهج، تحقق من مجلد المادة، راجع المطابقات، ثم نفّذ الربط داخل WordPress بعد اجتياز فحص الجاهزية.', 'olama-media-library'); ?></p>
            </div>
            <div class="olama-safety-badge"><span class="dashicons dashicons-shield"></span><strong><?php esc_html_e('Drive محمي', 'olama-media-library'); ?></strong><small><?php esc_html_e('الجرد والربط لا ينقلان ولا يحذفان الملفات أو المجلدات.', 'olama-media-library'); ?></small></div>
        </div>

        <div class="olama-media-panel olama-link-scope-panel">
            <div class="olama-section-heading">
                <div><span class="olama-step-kicker"><?php esc_html_e('نطاق العمل', 'olama-media-library'); ?></span><h2><?php esc_html_e('حدد المادة التي تريد فحصها', 'olama-media-library'); ?></h2></div>
                <span id="audit-scope-state" class="olama-scope-state"><?php esc_html_e('لم يتم اختيار مادة بعد', 'olama-media-library'); ?></span>
            </div>
            <div class="olama-media-toolbar olama-audit-toolbar">
                <label><span><?php esc_html_e('السنة الدراسية', 'olama-media-library'); ?></span><select id="audit-year-id"><?php foreach ($years as $year) : ?><option value="<?php echo esc_attr($year->id); ?>" <?php selected($active_year->id ?? 0, $year->id); ?>><?php echo esc_html($year->year_name); ?></option><?php endforeach; ?></select></label>
                <label><span><?php esc_html_e('الفصل', 'olama-media-library'); ?></span><select id="audit-semester"><?php foreach ($semesters as $semester) : ?><option value="<?php echo esc_attr($semester->id); ?>" <?php selected($active_semester->id ?? 0, $semester->id); ?>><?php echo esc_html($semester->semester_name); ?></option><?php endforeach; ?></select></label>
                <label><span><?php esc_html_e('الصف', 'olama-media-library'); ?></span><select id="audit-grade"><option value=""><?php esc_html_e('-- اختر الصف --', 'olama-media-library'); ?></option><?php foreach ($grades as $grade) : ?><option value="<?php echo esc_attr($grade->id); ?>"><?php echo esc_html($grade->grade_name); ?></option><?php endforeach; ?></select></label>
                <label><span><?php esc_html_e('المادة', 'olama-media-library'); ?></span><select id="audit-subject" disabled><option value=""><?php esc_html_e('-- اختر المادة --', 'olama-media-library'); ?></option></select></label>
                <button type="button" id="btn-audit-scope" class="button button-primary" disabled><?php esc_html_e('بدء فحص المادة', 'olama-media-library'); ?></button>
            </div>
        </div>

        <section class="olama-media-panel olama-rollout-readiness-panel" aria-labelledby="rollout-readiness-title">
            <div class="olama-section-heading">
                <div>
                    <span class="olama-step-kicker"><?php esc_html_e('جاهزية التشغيل', 'olama-media-library'); ?></span>
                    <h2 id="rollout-readiness-title"><?php esc_html_e('ملخص الصف قبل التفعيل الكامل', 'olama-media-library'); ?></h2>
                    <p><?php esc_html_e('يعرض حالة كل مادة والإجراء التالي من بيانات WordPress وآخر جرد Drive. هذا الفحص للقراءة فقط.', 'olama-media-library'); ?></p>
                </div>
                <button type="button" class="button button-primary" id="btn-rollout-readiness" disabled><?php esc_html_e('فحص جاهزية الصف', 'olama-media-library'); ?></button>
            </div>
            <div id="rollout-readiness-result" hidden>
                <div id="rollout-readiness-summary" class="olama-rollout-summary"></div>
                <div class="olama-table-scroll">
                    <table class="wp-list-table widefat striped olama-rollout-table">
                        <thead><tr>
                            <th><?php esc_html_e('المادة', 'olama-media-library'); ?></th>
                            <th><?php esc_html_e('الحالة', 'olama-media-library'); ?></th>
                            <th><?php esc_html_e('المجلدات', 'olama-media-library'); ?></th>
                            <th><?php esc_html_e('الفيديوهات', 'olama-media-library'); ?></th>
                            <th><?php esc_html_e('الإجراء التالي', 'olama-media-library'); ?></th>
                            <th><?php esc_html_e('فتح', 'olama-media-library'); ?></th>
                        </tr></thead>
                        <tbody id="rollout-readiness-body"></tbody>
                    </table>
                </div>
            </div>
        </section>

        <div class="olama-link-check-flow">
                <article class="olama-workflow-card" data-workflow-step="1">
                    <div class="olama-workflow-heading"><span class="olama-step-number">1</span><div><h2><?php esc_html_e('فحص Google Drive', 'olama-media-library'); ?></h2><p><?php esc_html_e('تأكد أن آخر جرد مكتمل وحديث. يمكنك تشغيل جرد جديد للقراءة فقط عند الحاجة.', 'olama-media-library'); ?></p></div></div>
                    <p><?php esc_html_e('يجمع معرفات المجلدات والملفات والمسارات ويكشف المجلدات المتكررة. لا ينقل أو ينشئ أو يحذف أي عنصر، ولا يغير روابط الدروس الحالية.', 'olama-media-library'); ?></p>
                    <div class="olama-inventory-actions">
                        <button type="button" class="button button-primary" id="btn-drive-inventory-partial" disabled><?php esc_html_e('جرد آمن — المجلد المحدد', 'olama-media-library'); ?></button>
                        <button type="button" class="button" id="btn-drive-inventory"><?php esc_html_e('الجرد الآمن الكامل', 'olama-media-library'); ?></button>
                    </div>
                    <p class="description"><?php esc_html_e('الجرد المحدد يفحص مجلد المادة وكل ما تحته فقط، ثم يدمج النتيجة مع بقية آخر جرد مكتمل.', 'olama-media-library'); ?></p>
                    <div id="drive-inventory-progress" class="notice notice-info inline" hidden><p></p></div>
                    <pre id="drive-inventory-result" class="olama-media-result" hidden></pre>
                </article>
                <article class="olama-workflow-card" data-workflow-step="2">
                    <div class="olama-workflow-heading"><span class="olama-step-number">2</span><div><h2><?php esc_html_e('تحديد مجلد المادة', 'olama-media-library'); ?></h2><p><?php esc_html_e('راجع المرشح والمسار ونسبة الثقة، أو انتقل لخطة شجرة جديدة عندما لا تكون المادة موجودة داخل الصف.', 'olama-media-library'); ?></p></div></div>
                    <p><?php esc_html_e('لا يعتمد النظام مادة من صف أو فصل آخر. إذا لم يوجد تطابق في المسار المحدد، تبقى عملية الربط مقفلة لكن تتاح معاينة إنشاء الشجرة الناقصة بأمان.', 'olama-media-library'); ?></p>
                    <button type="button" class="button" id="btn-drive-mapping-candidates" disabled><?php esc_html_e('عرض مرشّحات المجلد', 'olama-media-library'); ?></button>
                    <div id="drive-mapping-status" class="notice notice-info inline" hidden><p></p></div>
                    <table class="wp-list-table widefat striped" id="drive-mapping-table" hidden>
                        <thead><tr><th><?php esc_html_e('المجلد', 'olama-media-library'); ?></th><th><?php esc_html_e('المسار', 'olama-media-library'); ?></th><th><?php esc_html_e('الثقة', 'olama-media-library'); ?></th><th><?php esc_html_e('التعارض', 'olama-media-library'); ?></th><th><?php esc_html_e('الإجراء', 'olama-media-library'); ?></th></tr></thead>
                        <tbody id="drive-mapping-body"></tbody>
                    </table>
                </article>
                <article class="olama-workflow-card olama-workflow-card-wide" data-workflow-step="3">
                    <div class="olama-workflow-heading"><span class="olama-step-number">3</span><div><h2><?php esc_html_e('معاينة شجرة مجلدات المنهج', 'olama-media-library'); ?></h2><p><?php esc_html_e('يفحص السنة والفصل والصف والمادة والوحدات بالترتيب، ويعرض ما سيُعاد استخدامه وما يحتاج إلى إنشاء أو مراجعة.', 'olama-media-library'); ?></p></div></div>
                    <p><?php esc_html_e('هذه معاينة للقراءة فقط. لا تنشئ أو تنقل أو تعيد تسمية أي مجلد في Google Drive. يمكنك تنفيذ الخطة المراجعة أدناه ثم تشغيل جرد جديد لمطابقة الفيديوهات الموجودة. عند رفع فيديو جديد، ينشئ النظام المجلدات الناقصة تلقائياً إذا كان المسار واضحاً.', 'olama-media-library'); ?></p>
                    <button type="button" class="button" id="btn-folder-provisioning-preview" disabled><?php esc_html_e('إنشاء خطة المجلدات', 'olama-media-library'); ?></button>
                    <div id="folder-provisioning-summary" class="notice notice-info inline" hidden><p></p></div>
                    <table class="wp-list-table widefat striped" id="folder-provisioning-table" hidden>
                        <thead><tr><th><?php esc_html_e('مستوى الشجرة', 'olama-media-library'); ?></th><th><?php esc_html_e('الإجراء المقترح', 'olama-media-library'); ?></th><th><?php esc_html_e('المسار', 'olama-media-library'); ?></th><th><?php esc_html_e('Drive ID / المرشحات', 'olama-media-library'); ?></th><th><?php esc_html_e('السبب', 'olama-media-library'); ?></th><th><?php esc_html_e('قرار المراجعة', 'olama-media-library'); ?></th></tr></thead>
                        <tbody id="folder-provisioning-body"></tbody>
                    </table>
                    <div id="folder-provisioning-next-step" class="olama-workflow-transition notice notice-info inline" hidden>
                        <p id="folder-provisioning-next-message"></p>
                        <button type="button" class="button button-primary" id="btn-go-reconciliation" disabled><?php esc_html_e('الانتقال إلى مراجعة مطابقة الدروس', 'olama-media-library'); ?></button>
                    </div>
                    <div id="folder-provisioning-apply-gate" class="olama-folder-apply-gate notice notice-warning inline" hidden>
                        <p><strong><?php esc_html_e('تنفيذ خطة المجلدات المراجعة', 'olama-media-library'); ?></strong></p>
                        <p><?php esc_html_e('يعيد فحص Drive مباشرة قبل كل خطوة، ثم ينفذ فقط قرارات الإنشاء وإعادة التسمية التي راجعتها. لا يحذف أو ينقل أي مجلد أو ملف.', 'olama-media-library'); ?></p>
                        <p class="description"><?php esc_html_e('إذا توقف التنفيذ بعد إنشاء بعض المجلدات، لا يحذفها النظام؛ تحفظ معرفاتها وتعيد المحاولة استخدامها بأمان.', 'olama-media-library'); ?></p>
                        <button type="button" class="button" id="btn-folder-provisioning-readiness"><?php esc_html_e('فحص جاهزية إنشاء المجلدات', 'olama-media-library'); ?></button>
                        <div id="folder-provisioning-readiness-result" class="olama-media-result" hidden></div>
                        <p><label for="folder-provisioning-confirmation"><?php esc_html_e('بعد نجاح الفحص اكتب:', 'olama-media-library'); ?> <code>APPLY REVIEWED FOLDER PLAN</code></label></p>
                        <input type="text" id="folder-provisioning-confirmation" class="regular-text" autocomplete="off" disabled>
                        <button type="button" class="button button-primary" id="btn-folder-provisioning-apply" disabled><?php esc_html_e('تنفيذ خطة المجلدات', 'olama-media-library'); ?></button>
                        <pre id="folder-provisioning-apply-result" class="olama-media-result" hidden></pre>
                    </div>
                </article>
                <article class="olama-workflow-card olama-workflow-card-wide" data-workflow-step="4">
                    <div class="olama-workflow-heading"><span class="olama-step-number">4</span><div><h2><?php esc_html_e('مراجعة مطابقة الدروس', 'olama-media-library'); ?></h2><p><?php esc_html_e('تُفتح هذه المرحلة بعد اعتماد مجلد المادة واكتمال معاينة الشجرة دون تعارضات. راجع المقترحات وسجّل قرارًا لكل ملف.', 'olama-media-library'); ?></p></div></div>
                    <p><?php esc_html_e('يستخدم Drive ID للمادة المعتمدة ويقترح الوحدة والدرس لكل ملف من الجرد. يمكنك تسجيل قرار مرحلي لكل ملف، لكن هذه القرارات لا تغيّر مكتبة الفيديوهات أو Drive.', 'olama-media-library'); ?></p>
                    <button type="button" class="button" id="btn-reconciliation-preview" disabled><?php esc_html_e('إنشاء المعاينة', 'olama-media-library'); ?></button>
                    <div id="reconciliation-summary" class="notice notice-info inline" hidden><p></p></div>
                    <table class="wp-list-table widefat striped" id="reconciliation-table" hidden>
                        <thead><tr><th><?php esc_html_e('ملف Drive', 'olama-media-library'); ?></th><th><?php esc_html_e('الوحدة المقترحة', 'olama-media-library'); ?></th><th><?php esc_html_e('الدرس المقترح', 'olama-media-library'); ?></th><th><?php esc_html_e('الثقة', 'olama-media-library'); ?></th><th><?php esc_html_e('النتيجة', 'olama-media-library'); ?></th><th><?php esc_html_e('المراجعة المرحلية', 'olama-media-library'); ?></th></tr></thead>
                        <tbody id="reconciliation-body"></tbody>
                    </table>
                </article>
                <article class="olama-workflow-card olama-workflow-card-wide" data-workflow-step="5">
                    <div class="olama-workflow-heading"><span class="olama-step-number">5</span><div><h2><?php esc_html_e('الربط النهائي والتراجع', 'olama-media-library'); ?></h2><p><?php esc_html_e('افحص الجاهزية أولًا. لن يتاح التنفيذ إذا بقي قرار معلّق أو تعارض.', 'olama-media-library'); ?></p></div></div>
                    <div id="reconciliation-commit-gate" class="notice notice-warning inline" hidden>
                        <p><strong><?php esc_html_e('بوابة الربط النهائي في WordPress', 'olama-media-library'); ?></strong></p>
                        <p><?php esc_html_e('تفحص التعارضات أولاً، ثم تنشئ روابط الدروس المعتمدة داخل قاعدة بيانات WordPress بمعاملة واحدة. لا تعدّل أو تنقل أو تحذف أي عنصر في Google Drive.', 'olama-media-library'); ?></p>
                        <button type="button" class="button" id="btn-reconciliation-readiness"><?php esc_html_e('فحص جاهزية الربط النهائي', 'olama-media-library'); ?></button>
                        <div id="reconciliation-readiness-result" class="olama-media-result" hidden></div>
                        <p><label for="reconciliation-commit-confirmation"><?php esc_html_e('بعد نجاح الفحص اكتب:', 'olama-media-library'); ?> <code>COMMIT REVIEWED LINKS</code></label></p>
                        <input type="text" id="reconciliation-commit-confirmation" class="regular-text" autocomplete="off" disabled>
                        <button type="button" class="button button-primary" id="btn-reconciliation-commit" disabled><?php esc_html_e('تنفيذ الربط النهائي', 'olama-media-library'); ?></button>
                        <pre id="reconciliation-commit-result" class="olama-media-result" hidden></pre>
                        <hr>
                        <p><strong><?php esc_html_e('التراجع عن أحدث عملية ربط', 'olama-media-library'); ?></strong></p>
                        <p><?php esc_html_e('يفحص لقطات الروابط أولاً، ويرفض التراجع إذا تغيّر أي رابط بعد العملية. يؤثر في WordPress فقط ولا يغيّر Drive.', 'olama-media-library'); ?></p>
                        <button type="button" class="button" id="btn-reconciliation-rollback-readiness"><?php esc_html_e('فحص إمكانية التراجع', 'olama-media-library'); ?></button>
                        <pre id="reconciliation-rollback-readiness-result" class="olama-media-result" hidden></pre>
                        <p><label for="reconciliation-rollback-confirmation"><?php esc_html_e('بعد نجاح فحص التراجع اكتب:', 'olama-media-library'); ?> <code>ROLLBACK REVIEWED LINKS</code></label></p>
                        <input type="text" id="reconciliation-rollback-confirmation" class="regular-text" autocomplete="off" disabled>
                        <button type="button" class="button" id="btn-reconciliation-rollback" disabled><?php esc_html_e('تنفيذ التراجع', 'olama-media-library'); ?></button>
                        <pre id="reconciliation-rollback-result" class="olama-media-result" hidden></pre>
                    </div>
                </article>
        </div>

        <details id="olama-advanced-tools" class="olama-advanced-tools olama-technical-tools">
            <summary><span class="dashicons dashicons-admin-tools"></span> <?php esc_html_e('تشخيص تقني وأدوات صيانة', 'olama-media-library'); ?></summary>
            <p class="description"><?php esc_html_e('هذا القسم مخصص للدعم الفني. لا تحتاج إلى فتحه أثناء مسار الربط المعتاد.', 'olama-media-library'); ?></p>

            <div class="olama-v2-grid">
                <div class="olama-media-panel">
                    <h2><?php esc_html_e('إعادة بناء فهرس Google Drive', 'olama-media-library'); ?></h2>
                    <p><?php esc_html_e('يفحص جميع المجلدات. استخدمه فقط عند طلب الدعم الفني.', 'olama-media-library'); ?></p>
                    <button type="button" class="button" id="btn-v2-rebuild" <?php disabled(!$drive_sync_enabled); ?>><?php esc_html_e('إعادة بناء الفهرس', 'olama-media-library'); ?></button>
                    <pre id="v2-scan-result" class="olama-media-result" hidden></pre>
                </div>
                <div class="olama-media-panel">
                    <h2><?php esc_html_e('استيراد البيانات القديمة', 'olama-media-library'); ?></h2>
                    <p><?php esc_html_e('يُستخدم مرة واحدة فقط عند الانتقال من الإصدارات القديمة.', 'olama-media-library'); ?></p>
                    <button type="button" class="button" id="btn-import-legacy-data"><?php esc_html_e('استيراد البيانات القديمة', 'olama-media-library'); ?></button>
                    <pre id="maintenance-import-result" class="olama-media-result" hidden></pre>
                </div>
            </div>

            <div class="olama-media-panel" id="olama-diagnostic-logs">
                <div class="olama-v2-heading"><h2><?php esc_html_e('السجلات والتشخيص', 'olama-media-library'); ?></h2><button type="button" id="btn-refresh-log" class="button"><?php esc_html_e('تحديث السجلات', 'olama-media-library'); ?></button></div>
                <p class="olama-log-filters">
                    <input type="text" id="log-filter-job-uuid" class="regular-text" placeholder="<?php esc_attr_e('Job UUID', 'olama-media-library'); ?>">
                    <input type="text" id="log-filter-event-type" class="regular-text" placeholder="<?php esc_attr_e('Event type', 'olama-media-library'); ?>">
                    <input type="text" id="log-filter-error-code" class="regular-text" placeholder="<?php esc_attr_e('Error code', 'olama-media-library'); ?>">
                </p>
                <table class="wp-list-table widefat striped"><thead><tr>
                    <th><?php esc_html_e('الوقت', 'olama-media-library'); ?></th><th><?php esc_html_e('الحدث', 'olama-media-library'); ?></th>
                    <th><?php esc_html_e('الرسالة', 'olama-media-library'); ?></th><th><?php esc_html_e('الفيديو', 'olama-media-library'); ?></th>
                </tr></thead><tbody id="log-table-body"><tr><td colspan="4"><?php esc_html_e('اضغط تحديث السجلات.', 'olama-media-library'); ?></td></tr></tbody></table>
            </div>

            <div class="olama-media-panel"><h2><?php esc_html_e('آخر عمليات المزامنة', 'olama-media-library'); ?></h2>
                <table class="wp-list-table widefat striped"><thead><tr><th>Type</th><th>Status</th><th>Counts</th><th>Started</th><th>Finished</th></tr></thead><tbody id="v2-runs-body"></tbody></table>
            </div>

            <details class="olama-media-panel olama-v2-danger">
                <summary><?php esc_html_e('إعادة ضبط بيانات المزامنة', 'olama-media-library'); ?></summary>
                <p><?php esc_html_e('تحذير: قد يؤدي هذا الإجراء إلى إزالة روابط الفيديوهات. استخدمه فقط بتوجيه من الدعم الفني.', 'olama-media-library'); ?></p>
                <select id="v2-reset-scope"><option value="links_only">links only</option><option value="manifest_only">manifest only</option><option value="all_v2">all v2</option></select>
                <input type="text" id="v2-reset-confirmation" class="regular-text" placeholder="RESET V2 MEDIA INDEX">
                <button type="button" class="button" id="btn-v2-reset"><?php esc_html_e('إعادة الضبط', 'olama-media-library'); ?></button>
                <pre id="v2-reset-result" class="olama-media-result" hidden></pre>
            </details>
        </details>
        </details>
    </section>
    </section>
    <?php endif; ?>
</div>

<div id="video-preview-modal" class="olama-media-modal" hidden>
    <div class="olama-media-modal-box">
        <header>
            <h2 id="modal-video-title"></h2>
            <button type="button" class="olama-media-modal-close button-link">&times;</button>
        </header>
        <iframe id="video-preview-iframe" src="" allow="autoplay; encrypted-media" allowfullscreen></iframe>
    </div>
</div>

<input type="file" id="media-video-input" accept="video/mp4,.mp4" hidden>

<dialog id="olama-drive-picker" class="olama-drive-picker" dir="rtl" aria-labelledby="olama-picker-title">
    <header><h2 id="olama-picker-title"></h2><button type="button" class="button olama-picker-close" aria-label="<?php esc_attr_e('إغلاق', 'olama-media-library'); ?>">&times;</button></header>
    <p id="olama-picker-context"></p>
    <nav id="olama-picker-breadcrumbs" aria-label="<?php esc_attr_e('مسار المجلد', 'olama-media-library'); ?>"></nav>
    <div class="olama-picker-toolbar"><label><?php esc_html_e('تصفية الصفحة الحالية', 'olama-media-library'); ?><input type="search" id="olama-picker-search"></label><button type="button" class="button" id="olama-picker-refresh"><?php esc_html_e('تحديث المجلد', 'olama-media-library'); ?></button></div>
    <p id="olama-picker-message" role="status" aria-live="polite"></p>
    <div id="olama-picker-items"></div>
    <button type="button" class="button" id="olama-picker-more" hidden><?php esc_html_e('الصفحة التالية', 'olama-media-library'); ?></button>
    <section id="olama-picker-create-section" class="olama-picker-create-section" hidden aria-labelledby="olama-picker-create-title">
        <div><strong id="olama-picker-create-title"></strong><p id="olama-picker-create-help"></p></div>
        <button type="button" class="button" id="olama-picker-create-folder" disabled><?php esc_html_e('إنشاء مجلد المادة هنا', 'olama-media-library'); ?></button>
        <button type="button" class="button" id="olama-picker-open-existing" hidden><?php esc_html_e('فتح المجلد الموجود', 'olama-media-library'); ?></button>
    </section>
    <footer><label id="olama-picker-part-label"><?php esc_html_e('رقم الجزء (اختياري)', 'olama-media-library'); ?><input type="number" min="1" max="999" id="olama-picker-part"></label><button type="button" class="button button-primary" id="olama-picker-bind" hidden><?php esc_html_e('اعتماد هذا المجلد للمادة', 'olama-media-library'); ?></button><button type="button" class="button olama-picker-close"><?php esc_html_e('إغلاق', 'olama-media-library'); ?></button></footer>
</dialog>
