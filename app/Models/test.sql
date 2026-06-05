-- ابتدا وضعیت هر فروشگاه در هر سرویس را تعیین می‌کنیم
WITH slider_status AS (
    SELECT
        user_id,
        CASE
            WHEN MAX(CASE WHEN active = 1 THEN 1 ELSE 0 END) = 1 THEN 1
            ELSE 0
            END AS is_active
    FROM wp_api_slider_services
    GROUP BY user_id
),
     banner_status AS (
         SELECT
             user_id,
             CASE
                 WHEN MAX(CASE WHEN active = 1 THEN 1 ELSE 0 END) = 1 THEN 1
                 ELSE 0
                 END AS is_active
         FROM wp_api_banner_services
         GROUP BY user_id
     ),
     membership_status AS (
         SELECT
             user_id,
             CASE
                 WHEN MAX(CASE WHEN active = 1 THEN 1 ELSE 0 END) = 1 THEN 1
                 ELSE 0
                 END AS is_active
         FROM wp_api_membership_services
         GROUP BY user_id
     ),
     ittakhfif_status AS (
         SELECT
             user_id,
             CASE
                 WHEN MAX(CASE WHEN active = 1 THEN 1 ELSE 0 END) = 1 THEN 1
                 ELSE 0
                 END AS is_active
         FROM wp_api_it_takhfif_services
         GROUP BY user_id
     )

SELECT
    (SELECT COUNT(*) FROM wp_api_sellers) AS "Total Stores in DB",
    COUNT(DISTINCT CASE WHEN s.website IS NOT NULL AND s.website != '' THEN s.user_id END) AS "Total Online Stores",
    COUNT(DISTINCT CASE WHEN s.website IS NULL OR s.website = '' THEN s.user_id END) AS "Total Offline Stores",

    -- اسلایدر
    COUNT(DISTINCT sls.user_id) AS "Total Stores with Slider",
    COUNT(DISTINCT CASE WHEN sls.is_active = 1 THEN sls.user_id END) AS "Total Active Slider Stores",
    COUNT(DISTINCT CASE WHEN sls.is_active = 0 THEN sls.user_id END) AS "Total Inactive Slider Stores",

    -- بنر
    COUNT(DISTINCT bs.user_id) AS "Total Stores with Banner",
    COUNT(DISTINCT CASE WHEN bs.is_active = 1 THEN bs.user_id END) AS "Total Active Banner Stores",
    COUNT(DISTINCT CASE WHEN bs.is_active = 0 THEN bs.user_id END) AS "Total Inactive Banner Stores",

    -- عضویت
    COUNT(DISTINCT ms.user_id) AS "Total Stores with Membership",
    COUNT(DISTINCT CASE WHEN ms.is_active = 1 THEN ms.user_id END) AS "Total Active Membership Stores",
    COUNT(DISTINCT CASE WHEN ms.is_active = 0 THEN ms.user_id END) AS "Total Inactive Membership Stores",

    -- تخفیف آی‌تی
    COUNT(DISTINCT its.user_id) AS "Total Stores with IT Takhfif",
    COUNT(DISTINCT CASE WHEN its.is_active = 1 THEN its.user_id END) AS "Total Active IT Takhfif Stores",
    COUNT(DISTINCT CASE WHEN its.is_active = 0 THEN its.user_id END) AS "Total Inactive IT Takhfif Stores"

FROM wp_api_sellers s
         LEFT JOIN slider_status sls ON s.user_id = sls.user_id
         LEFT JOIN banner_status bs ON s.user_id = bs.user_id
         LEFT JOIN membership_status ms ON s.user_id = ms.user_id
         LEFT JOIN ittakhfif_status its ON s.user_id = its.user_id;
