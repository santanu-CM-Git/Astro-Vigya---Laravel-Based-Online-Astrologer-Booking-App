    DROP VIEW IF EXISTS astrovigya.subCategoryView;

    CREATE VIEW astrovigya.subCategoryView AS SELECT

    sub.id as strore_sub_category_id,
    sub.store_category_id,
    sub.product_name,
    sub.carat,
    sub.origin,
    sub.original_price,
    sub.purches_price,
    sub.header,
    sub.description,
    sub.product_img,
    sub.status,

    category.category_name,
    category.description category_description,
    category.category_img


    FROM  astrovigya.store_sub_categories  AS sub 
    LEFT OUTER JOIN astrovigya.store_categories  AS category ON sub.store_category_id = category.id