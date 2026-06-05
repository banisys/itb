-----------------------------------------------------------------------------------------------general-ok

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

    -- Slider
    COUNT(DISTINCT sls.user_id) AS "Total Stores with Slider",
    COUNT(DISTINCT CASE WHEN sls.is_active = 1 THEN sls.user_id END) AS "Total Active Slider Stores",
    COUNT(DISTINCT CASE WHEN sls.is_active = 0 THEN sls.user_id END) AS "Total Inactive Slider Stores",

    -- Banner
    COUNT(DISTINCT bs.user_id) AS "Total Stores with Banner",
    COUNT(DISTINCT CASE WHEN bs.is_active = 1 THEN bs.user_id END) AS "Total Active Banner Stores",
    COUNT(DISTINCT CASE WHEN bs.is_active = 0 THEN bs.user_id END) AS "Total Inactive Banner Stores",

    -- Membership
    COUNT(DISTINCT ms.user_id) AS "Total Stores with Membership",
    COUNT(DISTINCT CASE WHEN ms.is_active = 1 THEN ms.user_id END) AS "Total Active Membership Stores",
    COUNT(DISTINCT CASE WHEN ms.is_active = 0 THEN ms.user_id END) AS "Total Inactive Membership Stores",

    -- ITTakhfif
    COUNT(DISTINCT its.user_id) AS "Total Stores with IT Takhfif",
    COUNT(DISTINCT CASE WHEN its.is_active = 1 THEN its.user_id END) AS "Total Active IT Takhfif Stores",
    COUNT(DISTINCT CASE WHEN its.is_active = 0 THEN its.user_id END) AS "Total Inactive IT Takhfif Stores"

FROM wp_api_sellers s
         LEFT JOIN slider_status sls ON s.user_id = sls.user_id
         LEFT JOIN banner_status bs ON s.user_id = bs.user_id
         LEFT JOIN membership_status ms ON s.user_id = ms.user_id
         LEFT JOIN ittakhfif_status its ON s.user_id = its.user_id;


-----------------------------------------------------------------------------------------------cities-ok

SELECT c.name                                          AS "City",
       st.name                                         AS "Province",

       -- Slider
       COUNT(sl.user_id)                               AS "Total Stores with Slider",
       SUM(CASE WHEN sl.active = 1 THEN 1 ELSE 0 END)  AS "Total Active Slider Stores",
       SUM(CASE WHEN sl.active <> 1 THEN 1 ELSE 0 END) AS "Total Inactive Slider Stores",

       -- Membership
       COUNT(m.user_id)                                AS "Total Stores with Membership",
       SUM(CASE WHEN m.active = 1 THEN 1 ELSE 0 END)   AS "Total Active Membership Stores",
       SUM(CASE WHEN m.active <> 1 THEN 1 ELSE 0 END)  AS "Total Inactive Membership Stores",

       -- Banner
       COUNT(b.user_id)                                AS "Total Stores with Banner",
       SUM(CASE WHEN b.active = 1 THEN 1 ELSE 0 END)   AS "Total Active Banner Stores",
       SUM(CASE WHEN b.active <> 1 THEN 1 ELSE 0 END)  AS "Total Inactive Banner Stores",

       -- IT Takhfif
       COUNT(t.user_id)                                AS "Total Stores with IT Takhfif",
       SUM(CASE WHEN t.active = 1 THEN 1 ELSE 0 END)   AS "Total Active IT Takhfif Stores",
       SUM(CASE WHEN t.active <> 1 THEN 1 ELSE 0 END)  AS "Total Inactive IT Takhfif Stores"
FROM wp_api_users u
         JOIN wp_api_cities c ON u.city_id = c.id
         JOIN wp_api_states st ON c.state_id = st.id
-- Slider:
         LEFT JOIN (SELECT user_id,
                           CASE WHEN MAX(CASE WHEN active = 1 THEN 1 ELSE 0 END) = 1 THEN 1 ELSE 0 END AS active
                    FROM wp_api_slider_services
                    GROUP BY user_id) sl ON u.id = sl.user_id

--Membership:
         LEFT JOIN (SELECT user_id,
                           CASE WHEN MAX(CASE WHEN active = 1 THEN 1 ELSE 0 END) = 1 THEN 1 ELSE 0 END AS active
                    FROM wp_api_membership_services
                    GROUP BY user_id) m ON u.id = m.user_id

--  Banner:
         LEFT JOIN (SELECT user_id,
                           CASE WHEN MAX(CASE WHEN active = 1 THEN 1 ELSE 0 END) = 1 THEN 1 ELSE 0 END AS active
                    FROM wp_api_banner_services
                    GROUP BY user_id) b ON u.id = b.user_id

-- IT Takhfif
         LEFT JOIN (SELECT user_id,
                           CASE WHEN MAX(CASE WHEN active = 1 THEN 1 ELSE 0 END) = 1 THEN 1 ELSE 0 END AS active
                    FROM wp_api_it_takhfif_services
                    GROUP BY user_id) t ON u.id = t.user_id

WHERE u.id IS NOT NULL
GROUP BY c.name, st.name
ORDER BY st.ordering, c.ordering;


-----------------------------------------------------------------------------------------------cats-ok

WITH user_membership_status AS (SELECT u.id                                          AS user_id,
                                       MAX(CASE WHEN m.active = 1 THEN 1 ELSE 0 END) AS has_active_membership
                                FROM wp_api_users u
                                         LEFT JOIN
                                     wp_api_membership_services m ON u.id = m.user_id
                                GROUP BY u.id)
SELECT COALESCE(cat.name, 'Without Category(Has Not Been Active Yet)')       AS "Category",
       COALESCE(cat.id, '-')                                                 AS "Category Id",
       COALESCE(cat_parent.name, '-')                                        AS "Parent Category",
       COUNT(DISTINCT u.id)                                                  AS "Total Stores",
       COUNT(DISTINCT CASE WHEN ums.has_active_membership = 1 THEN u.id END) AS "Total Active Panel Stores",
       COUNT(DISTINCT CASE WHEN ums.has_active_membership = 0 THEN u.id END) AS "Total Inactive Panel Stores"
FROM wp_api_users u
         LEFT JOIN
     user_membership_status ums ON u.id = ums.user_id
         LEFT JOIN
     wp_api_prices p ON u.id = p.user_id
         LEFT JOIN
     wp_api_products pr ON p.product_id = pr.id
         LEFT JOIN
     wp_api_categories cat ON pr.category_id = cat.id
         LEFT JOIN
     wp_api_categories cat_parent ON cat.parent_id = cat_parent.id
GROUP BY COALESCE(cat.name, 'Without Category(Has Not Been Active Yet)'),
         COALESCE(cat_parent.name, '-'),
         cat.id
ORDER BY COALESCE(cat.parent_id, cat.id),
         CASE WHEN cat.parent_id IS NULL THEN 0 ELSE 1 END,
         cat.ordering;

