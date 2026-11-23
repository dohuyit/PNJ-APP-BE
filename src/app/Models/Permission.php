<?php

namespace App\Models;

/**
 * Danh mục phân quyền Admin Console — khai báo trong code, không có collection riêng.
 * Vai trò lưu roles.permissions = [{module, actions}]; ability khi check Gate / route có dạng "<module>.<action>".
 * Route chỉ gán quyền bằng hằng số ability, ex: ->can(Permission::LEADS_VIEW)
 */
class Permission
{
    ##-------------------------------Group (nhóm sidebar)---------------------------
    public const string GROUP_OVERVIEW = 'Tổng quan';
    public const string GROUP_CUSTOMER = 'Khách hàng';
    public const string GROUP_ARTICLE = 'Bài viết';
    public const string GROUP_WEBSITE = 'Trang web';
    public const string GROUP_SEO = 'SEO';
    public const string GROUP_SYSTEM = 'Hệ thống';

    ##-------------------------------Module (= data-panel trong admin)--------------
    public const string MODULE_OVERVIEW = 'overview';
    public const string MODULE_LEADS = 'leads';
    public const string MODULE_EMAIL = 'email';
    public const string MODULE_CONTENT = 'content';
    public const string MODULE_COLLECTIONS = 'collections';
    public const string MODULE_CALENDAR = 'calendar';
    public const string MODULE_SITECONTENT = 'sitecontent';
    public const string MODULE_CATALOG = 'catalog';
    public const string MODULE_CAMPAIGNS = 'campaigns';
    public const string MODULE_PLATFORM_UPDATES = 'platform-updates';
    public const string MODULE_SEO_META = 'seo-meta';
    public const string MODULE_SEO_SCHEMA = 'seo-schema';
    public const string MODULE_SEO_TECH = 'seo-tech';
    public const string MODULE_SEO_SCRIPTS = 'seo-scripts';
    public const string MODULE_SECURITY = 'security';

    ##-------------------------------Action------------------------------------------
    public const string ACTION_VIEW = 'view';
    public const string ACTION_CREATE = 'create';
    public const string ACTION_EDIT = 'edit';
    public const string ACTION_PUBLISH = 'publish';
    public const string ACTION_DELETE = 'delete';
    public const string ACTION_EXPORT = 'export';

    ##-------------------------------Ability "module.action" dùng trong ->can()------
    ## Tổng quan
    public const string OVERVIEW_VIEW = self::MODULE_OVERVIEW . '.' . self::ACTION_VIEW;

    ## Yêu cầu tư vấn
    public const string LEADS_VIEW = self::MODULE_LEADS . '.' . self::ACTION_VIEW;
    public const string LEADS_CREATE = self::MODULE_LEADS . '.' . self::ACTION_CREATE;
    public const string LEADS_EDIT = self::MODULE_LEADS . '.' . self::ACTION_EDIT;
    public const string LEADS_DELETE = self::MODULE_LEADS . '.' . self::ACTION_DELETE;
    public const string LEADS_EXPORT = self::MODULE_LEADS . '.' . self::ACTION_EXPORT;

    ## Email & bản tin
    public const string EMAIL_VIEW = self::MODULE_EMAIL . '.' . self::ACTION_VIEW;
    public const string EMAIL_CREATE = self::MODULE_EMAIL . '.' . self::ACTION_CREATE;
    public const string EMAIL_EDIT = self::MODULE_EMAIL . '.' . self::ACTION_EDIT;
    public const string EMAIL_PUBLISH = self::MODULE_EMAIL . '.' . self::ACTION_PUBLISH;
    public const string EMAIL_DELETE = self::MODULE_EMAIL . '.' . self::ACTION_DELETE;
    public const string EMAIL_EXPORT = self::MODULE_EMAIL . '.' . self::ACTION_EXPORT;

    ## Bài viết
    public const string CONTENT_VIEW = self::MODULE_CONTENT . '.' . self::ACTION_VIEW;
    public const string CONTENT_CREATE = self::MODULE_CONTENT . '.' . self::ACTION_CREATE;
    public const string CONTENT_EDIT = self::MODULE_CONTENT . '.' . self::ACTION_EDIT;
    public const string CONTENT_PUBLISH = self::MODULE_CONTENT . '.' . self::ACTION_PUBLISH;
    public const string CONTENT_DELETE = self::MODULE_CONTENT . '.' . self::ACTION_DELETE;
    public const string CONTENT_EXPORT = self::MODULE_CONTENT . '.' . self::ACTION_EXPORT;

    ## Bài viết nổi bật
    public const string COLLECTIONS_VIEW = self::MODULE_COLLECTIONS . '.' . self::ACTION_VIEW;
    public const string COLLECTIONS_CREATE = self::MODULE_COLLECTIONS . '.' . self::ACTION_CREATE;
    public const string COLLECTIONS_EDIT = self::MODULE_COLLECTIONS . '.' . self::ACTION_EDIT;
    public const string COLLECTIONS_DELETE = self::MODULE_COLLECTIONS . '.' . self::ACTION_DELETE;

    ## Lịch xuất bản (chỉ-đọc; projection từ 6 collection nguồn qua event sync)
    public const string CALENDAR_VIEW = self::MODULE_CALENDAR . '.' . self::ACTION_VIEW;

    ## Nội dung trang
    public const string SITECONTENT_VIEW = self::MODULE_SITECONTENT . '.' . self::ACTION_VIEW;
    public const string SITECONTENT_EDIT = self::MODULE_SITECONTENT . '.' . self::ACTION_EDIT;
    public const string SITECONTENT_PUBLISH = self::MODULE_SITECONTENT . '.' . self::ACTION_PUBLISH;

    ## Dịch vụ & kiến thức
    public const string CATALOG_VIEW = self::MODULE_CATALOG . '.' . self::ACTION_VIEW;
    public const string CATALOG_CREATE = self::MODULE_CATALOG . '.' . self::ACTION_CREATE;
    public const string CATALOG_EDIT = self::MODULE_CATALOG . '.' . self::ACTION_EDIT;
    public const string CATALOG_DELETE = self::MODULE_CATALOG . '.' . self::ACTION_DELETE;

    ## Chiến dịch nổi bật
    public const string CAMPAIGNS_VIEW = self::MODULE_CAMPAIGNS . '.' . self::ACTION_VIEW;
    public const string CAMPAIGNS_CREATE = self::MODULE_CAMPAIGNS . '.' . self::ACTION_CREATE;
    public const string CAMPAIGNS_EDIT = self::MODULE_CAMPAIGNS . '.' . self::ACTION_EDIT;
    public const string CAMPAIGNS_DELETE = self::MODULE_CAMPAIGNS . '.' . self::ACTION_DELETE;

    ## Cập nhật TikTok Shop
    public const string PLATFORM_UPDATES_VIEW = self::MODULE_PLATFORM_UPDATES . '.' . self::ACTION_VIEW;
    public const string PLATFORM_UPDATES_CREATE = self::MODULE_PLATFORM_UPDATES . '.' . self::ACTION_CREATE;
    public const string PLATFORM_UPDATES_EDIT = self::MODULE_PLATFORM_UPDATES . '.' . self::ACTION_EDIT;
    public const string PLATFORM_UPDATES_DELETE = self::MODULE_PLATFORM_UPDATES . '.' . self::ACTION_DELETE;

    ## Thẻ meta & chia sẻ
    public const string SEO_META_VIEW = self::MODULE_SEO_META . '.' . self::ACTION_VIEW;
    public const string SEO_META_EDIT = self::MODULE_SEO_META . '.' . self::ACTION_EDIT;

    ## Dữ liệu có cấu trúc
    public const string SEO_SCHEMA_VIEW = self::MODULE_SEO_SCHEMA . '.' . self::ACTION_VIEW;
    public const string SEO_SCHEMA_CREATE = self::MODULE_SEO_SCHEMA . '.' . self::ACTION_CREATE;
    public const string SEO_SCHEMA_EDIT = self::MODULE_SEO_SCHEMA . '.' . self::ACTION_EDIT;
    public const string SEO_SCHEMA_DELETE = self::MODULE_SEO_SCHEMA . '.' . self::ACTION_DELETE;

    ## Robots.txt & sitemap
    public const string SEO_TECH_VIEW = self::MODULE_SEO_TECH . '.' . self::ACTION_VIEW;
    public const string SEO_TECH_EDIT = self::MODULE_SEO_TECH . '.' . self::ACTION_EDIT;

    ## Mã theo dõi & script
    public const string SEO_SCRIPTS_VIEW = self::MODULE_SEO_SCRIPTS . '.' . self::ACTION_VIEW;
    public const string SEO_SCRIPTS_CREATE = self::MODULE_SEO_SCRIPTS . '.' . self::ACTION_CREATE;
    public const string SEO_SCRIPTS_EDIT = self::MODULE_SEO_SCRIPTS . '.' . self::ACTION_EDIT;
    public const string SEO_SCRIPTS_DELETE = self::MODULE_SEO_SCRIPTS . '.' . self::ACTION_DELETE;

    ## Bảo mật & phân quyền
    public const string SECURITY_VIEW = self::MODULE_SECURITY . '.' . self::ACTION_VIEW;
    public const string SECURITY_CREATE = self::MODULE_SECURITY . '.' . self::ACTION_CREATE;
    public const string SECURITY_EDIT = self::MODULE_SECURITY . '.' . self::ACTION_EDIT;
    public const string SECURITY_DELETE = self::MODULE_SECURITY . '.' . self::ACTION_DELETE;

    /**
     * Danh sách module mặc định (ma trận quyền ở UI Bảo mật & phân quyền).
     */
    public static function getDefaultModules(): array
    {
        return [
            [
                'key' => self::MODULE_OVERVIEW,
                'group' => self::GROUP_OVERVIEW,
                'label' => 'Tổng quan',
                'description' => "Số liệu tổng hợp, GMV, hoạt động gần đây",
                'icon' => 'dashboard',
                'order' => 1,
                'actions' => [
                    ['key' => self::ACTION_VIEW, 'label' => 'Xem', 'description' => 'Xem và mở trang'],
                ],
            ],
            [
                'key' => self::MODULE_LEADS,
                'group' => self::GROUP_CUSTOMER,
                'label' => 'Yêu cầu tư vấn',
                'description' => "Lead, ngữ cảnh CTA, cấu hình form",
                'icon' => 'support_agent',
                'order' => 2,
                'actions' => [
                    ['key' => self::ACTION_VIEW, 'label' => 'Xem', 'description' => 'Xem và mở trang'],
                    ['key' => self::ACTION_CREATE, 'label' => 'Tạo', 'description' => 'Thêm mới dữ liệu'],
                    ['key' => self::ACTION_EDIT, 'label' => 'Sửa', 'description' => 'Chỉnh sửa dữ liệu'],
                    ['key' => self::ACTION_DELETE, 'label' => 'Xoá', 'description' => 'Xoá dữ liệu'],
                    ['key' => self::ACTION_EXPORT, 'label' => 'Xuất dữ liệu', 'description' => 'Tải / xuất CSV'],
                ],
            ],
            [
                'key' => self::MODULE_EMAIL,
                'group' => self::GROUP_CUSTOMER,
                'label' => 'Email & bản tin',
                'description' => "Newsletter và người đăng ký",
                'icon' => 'outgoing_mail',
                'order' => 3,
                'actions' => [
                    ['key' => self::ACTION_VIEW, 'label' => 'Xem', 'description' => 'Xem và mở trang'],
                    ['key' => self::ACTION_CREATE, 'label' => 'Tạo', 'description' => 'Thêm mới dữ liệu'],
                    ['key' => self::ACTION_EDIT, 'label' => 'Sửa', 'description' => 'Chỉnh sửa dữ liệu'],
                    ['key' => self::ACTION_PUBLISH, 'label' => 'Xuất bản', 'description' => 'Xuất bản / gửi / đưa lên landing'],
                    ['key' => self::ACTION_DELETE, 'label' => 'Xoá', 'description' => 'Xoá dữ liệu'],
                    ['key' => self::ACTION_EXPORT, 'label' => 'Xuất dữ liệu', 'description' => 'Tải / xuất CSV'],
                ],
            ],
            [
                'key' => self::MODULE_CONTENT,
                'group' => self::GROUP_ARTICLE,
                'label' => 'Bài viết',
                'description' => "Bài viết, chuyên mục, thẻ, tác giả, kho ảnh",
                'icon' => 'apps',
                'order' => 4,
                'actions' => [
                    ['key' => self::ACTION_VIEW, 'label' => 'Xem', 'description' => 'Xem và mở trang'],
                    ['key' => self::ACTION_CREATE, 'label' => 'Tạo', 'description' => 'Thêm mới dữ liệu'],
                    ['key' => self::ACTION_EDIT, 'label' => 'Sửa', 'description' => 'Chỉnh sửa dữ liệu'],
                    ['key' => self::ACTION_PUBLISH, 'label' => 'Xuất bản', 'description' => 'Xuất bản / gửi / đưa lên landing'],
                    ['key' => self::ACTION_DELETE, 'label' => 'Xoá', 'description' => 'Xoá dữ liệu'],
                    ['key' => self::ACTION_EXPORT, 'label' => 'Xuất dữ liệu', 'description' => 'Tải / xuất CSV'],
                ],
            ],
            [
                'key' => self::MODULE_COLLECTIONS,
                'group' => self::GROUP_ARTICLE,
                'label' => 'Bài viết nổi bật',
                'description' => "Editor's Picks trang Tin tức",
                'icon' => 'collections_bookmark',
                'order' => 5,
                'actions' => [
                    ['key' => self::ACTION_VIEW, 'label' => 'Xem', 'description' => 'Xem và mở trang'],
                    ['key' => self::ACTION_CREATE, 'label' => 'Tạo', 'description' => 'Thêm mới dữ liệu'],
                    ['key' => self::ACTION_EDIT, 'label' => 'Sửa', 'description' => 'Chỉnh sửa dữ liệu'],
                    ['key' => self::ACTION_DELETE, 'label' => 'Xoá', 'description' => 'Xoá dữ liệu'],
                ],
            ],
            [
                'key' => self::MODULE_CALENDAR,
                'group' => self::GROUP_ARTICLE,
                'label' => 'Lịch xuất bản',
                'description' => "Lịch nội dung theo ngày (chỉ xem)",
                'icon' => 'calendar_month',
                'order' => 6,
                'actions' => [
                    ['key' => self::ACTION_VIEW, 'label' => 'Xem', 'description' => 'Xem và mở trang'],
                ],
            ],
            [
                'key' => self::MODULE_SITECONTENT,
                'group' => self::GROUP_WEBSITE,
                'label' => 'Nội dung trang',
                'description' => "Khối nội dung các trang, pháp lý",
                'icon' => 'web_stories',
                'order' => 7,
                'actions' => [
                    ['key' => self::ACTION_VIEW, 'label' => 'Xem', 'description' => 'Xem và mở trang'],
                    ['key' => self::ACTION_EDIT, 'label' => 'Sửa', 'description' => 'Chỉnh sửa dữ liệu'],
                    ['key' => self::ACTION_PUBLISH, 'label' => 'Xuất bản', 'description' => 'Xuất bản / gửi / đưa lên landing'],
                ],
            ],
            [
                'key' => self::MODULE_CATALOG,
                'group' => self::GROUP_WEBSITE,
                'label' => 'Dịch vụ & kiến thức',
                'description' => "Dịch vụ, lộ trình, chủ đề, tài liệu, video, sự kiện",
                'icon' => 'sell',
                'order' => 8,
                'actions' => [
                    ['key' => self::ACTION_VIEW, 'label' => 'Xem', 'description' => 'Xem và mở trang'],
                    ['key' => self::ACTION_CREATE, 'label' => 'Tạo', 'description' => 'Thêm mới dữ liệu'],
                    ['key' => self::ACTION_EDIT, 'label' => 'Sửa', 'description' => 'Chỉnh sửa dữ liệu'],
                    ['key' => self::ACTION_DELETE, 'label' => 'Xoá', 'description' => 'Xoá dữ liệu'],
                ],
            ],
            [
                'key' => self::MODULE_CAMPAIGNS,
                'group' => self::GROUP_WEBSITE,
                'label' => 'Chiến dịch nổi bật',
                'description' => "Carousel chiến dịch trang chủ",
                'icon' => 'bolt',
                'order' => 9,
                'actions' => [
                    ['key' => self::ACTION_VIEW, 'label' => 'Xem', 'description' => 'Xem và mở trang'],
                    ['key' => self::ACTION_CREATE, 'label' => 'Tạo', 'description' => 'Thêm mới dữ liệu'],
                    ['key' => self::ACTION_EDIT, 'label' => 'Sửa', 'description' => 'Chỉnh sửa dữ liệu'],
                    ['key' => self::ACTION_DELETE, 'label' => 'Xoá', 'description' => 'Xoá dữ liệu'],
                ],
            ],
            [
                'key' => self::MODULE_PLATFORM_UPDATES,
                'group' => self::GROUP_WEBSITE,
                'label' => 'Cập nhật TikTok Shop',
                'description' => "Cập nhật nền tảng trang chủ",
                'icon' => 'cloud_sync',
                'order' => 10,
                'actions' => [
                    ['key' => self::ACTION_VIEW, 'label' => 'Xem', 'description' => 'Xem và mở trang'],
                    ['key' => self::ACTION_CREATE, 'label' => 'Tạo', 'description' => 'Thêm mới dữ liệu'],
                    ['key' => self::ACTION_EDIT, 'label' => 'Sửa', 'description' => 'Chỉnh sửa dữ liệu'],
                    ['key' => self::ACTION_DELETE, 'label' => 'Xoá', 'description' => 'Xoá dữ liệu'],
                ],
            ],
            [
                'key' => self::MODULE_SEO_META,
                'group' => self::GROUP_SEO,
                'label' => 'Thẻ meta & chia sẻ',
                'description' => "SEO từng trang, meta toàn site",
                'icon' => 'title',
                'order' => 11,
                'actions' => [
                    ['key' => self::ACTION_VIEW, 'label' => 'Xem', 'description' => 'Xem và mở trang'],
                    ['key' => self::ACTION_EDIT, 'label' => 'Sửa', 'description' => 'Chỉnh sửa dữ liệu'],
                ],
            ],
            [
                'key' => self::MODULE_SEO_SCHEMA,
                'group' => self::GROUP_SEO,
                'label' => 'Dữ liệu có cấu trúc',
                'description' => "JSON-LD, thông tin doanh nghiệp",
                'icon' => 'data_object',
                'order' => 12,
                'actions' => [
                    ['key' => self::ACTION_VIEW, 'label' => 'Xem', 'description' => 'Xem và mở trang'],
                    ['key' => self::ACTION_CREATE, 'label' => 'Tạo', 'description' => 'Thêm mới dữ liệu'],
                    ['key' => self::ACTION_EDIT, 'label' => 'Sửa', 'description' => 'Chỉnh sửa dữ liệu'],
                    ['key' => self::ACTION_DELETE, 'label' => 'Xoá', 'description' => 'Xoá dữ liệu'],
                ],
            ],
            [
                'key' => self::MODULE_SEO_TECH,
                'group' => self::GROUP_SEO,
                'label' => 'Robots.txt & sitemap',
                'description' => "robots.txt, sitemap.xml",
                'icon' => 'map',
                'order' => 13,
                'actions' => [
                    ['key' => self::ACTION_VIEW, 'label' => 'Xem', 'description' => 'Xem và mở trang'],
                    ['key' => self::ACTION_EDIT, 'label' => 'Sửa', 'description' => 'Chỉnh sửa dữ liệu'],
                ],
            ],
            [
                'key' => self::MODULE_SEO_SCRIPTS,
                'group' => self::GROUP_SEO,
                'label' => 'Mã theo dõi & script',
                'description' => "Script chèn vào landing",
                'icon' => 'code',
                'order' => 14,
                'actions' => [
                    ['key' => self::ACTION_VIEW, 'label' => 'Xem', 'description' => 'Xem và mở trang'],
                    ['key' => self::ACTION_CREATE, 'label' => 'Tạo', 'description' => 'Thêm mới dữ liệu'],
                    ['key' => self::ACTION_EDIT, 'label' => 'Sửa', 'description' => 'Chỉnh sửa dữ liệu'],
                    ['key' => self::ACTION_DELETE, 'label' => 'Xoá', 'description' => 'Xoá dữ liệu'],
                ],
            ],
            [
                'key' => self::MODULE_SECURITY,
                'group' => self::GROUP_SYSTEM,
                'label' => 'Bảo mật & phân quyền',
                'description' => "Người dùng, vai trò, audit log",
                'icon' => 'admin_panel_settings',
                'order' => 15,
                'actions' => [
                    ['key' => self::ACTION_VIEW, 'label' => 'Xem', 'description' => 'Xem và mở trang'],
                    ['key' => self::ACTION_CREATE, 'label' => 'Tạo', 'description' => 'Thêm mới dữ liệu'],
                    ['key' => self::ACTION_EDIT, 'label' => 'Sửa', 'description' => 'Chỉnh sửa dữ liệu'],
                    ['key' => self::ACTION_DELETE, 'label' => 'Xoá', 'description' => 'Xoá dữ liệu'],
                ],
            ],
        ];
    }

    public static function getAllGroup(): array
    {
        return [
            self::GROUP_OVERVIEW,
            self::GROUP_CUSTOMER,
            self::GROUP_ARTICLE,
            self::GROUP_WEBSITE,
            self::GROUP_SEO,
            self::GROUP_SYSTEM,
        ];
    }

    public static function getAllModule(): array
    {
        $vals = [];
        foreach (self::getDefaultModules() as $module) {
            $vals[$module['key']] = $module['label'];
        }
        return $vals;
    }

    public static function getAllAction(): array
    {
        return [
            self::ACTION_VIEW => "Xem",
            self::ACTION_CREATE => "Tạo",
            self::ACTION_EDIT => "Sửa",
            self::ACTION_PUBLISH => "Xuất bản",
            self::ACTION_DELETE => "Xoá",
            self::ACTION_EXPORT => "Xuất dữ liệu",
        ];
    }

    /**
     * Action hợp lệ của 1 module, ex: seo-meta → [view, edit]
     */
    public static function getModuleActions(string $module): array
    {
        foreach (self::getDefaultModules() as $item) {
            if ($item['key'] === $module) {
                return array_column($item['actions'], 'key');
            }
        }
        return [];
    }

    public static function ability(string $module, string $action): string
    {
        return $module . '.' . $action;
    }

    /**
     * Toàn bộ ability "module.action" derive từ getDefaultModules() — AppServiceProvider dùng để đăng ký Gate.
     */
    public static function getAllAbilities(): array
    {
        $abilities = [];
        foreach (self::getDefaultModules() as $module) {
            foreach ($module['actions'] as $action) {
                $abilities[] = self::ability($module['key'], $action['key']);
            }
        }
        return $abilities;
    }
}
