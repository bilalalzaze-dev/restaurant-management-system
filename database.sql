-- قاعدة بيانات نظام إدارة قائمة مطعم Castellina
-- متوافقة مع MySQL / MariaDB واستضافة InfinityFree

DROP TABLE IF EXISTS `menu_items`;

DROP TABLE IF EXISTS `admins`;

CREATE TABLE `admins` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `username` VARCHAR(50) NOT NULL UNIQUE COMMENT 'اسم مستخدم المشرف',
    `password_hash` VARCHAR(255) NOT NULL COMMENT 'كلمة المرور المشفرة',
    `full_name` VARCHAR(100) NOT NULL COMMENT 'الاسم الكامل للمشرف',
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- حساب مشرف افتراضي:
-- اسم المستخدم: admin
-- كلمة المرور: Admin@2026
INSERT INTO
    `admins` (
        `username`,
        `password_hash`,
        `full_name`
    )
VALUES (
        'admin',
        '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
        'إدارة مطعم Castellina'
    );

CREATE TABLE `menu_items` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(150) NOT NULL COMMENT 'اسم الصنف',
    `description` TEXT DEFAULT NULL COMMENT 'وصف الصنف',
    `category` VARCHAR(50) NOT NULL COMMENT 'الفئة: أطباق رئيسية، مشروبات، حلويات',
    `price` DECIMAL(10, 2) NOT NULL COMMENT 'السعر بالريال السعودي',
    `availability` ENUM('متوفر', 'غير متوفر') NOT NULL DEFAULT 'متوفر' COMMENT 'حالة التوفر',
    `image` VARCHAR(255) DEFAULT NULL COMMENT 'مسار صورة الصنف',
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- البيانات الأولية للأصناف الثمانية
INSERT INTO
    `menu_items` (
        `name`,
        `description`,
        `category`,
        `price`,
        `availability`,
        `image`
    )
VALUES (
        'ستيك لحم مشوي بالأعشاب',
        'شرائح ستيك بقري متبلة ومشوية بإتقان مع إكليل الجبل، بطاطس محمصة، وطماطم كرزية طازجة.',
        'أطباق رئيسية',
        78.00,
        'متوفر',
        'uploads/steak.jpg'
    ),
    (
        'بيتزا مارغريتا بالريحان',
        'عجينة مخمرة بعناية مع صلصة طماطم إيطالية غنية، جبنة موزاريلا ذائبة، وأوراق ريحان طازجة.',
        'أطباق رئيسية',
        46.00,
        'متوفر',
        'uploads/pizza.jpg'
    ),
    (
        'باستا كريمية بالدجاج والفلفل الأحمر',
        'مكرونة فيتوتشيني بصلصة الكريمة الغنية مع قطع الدجاج المتبلة، الفلفل الأحمر، والبقدونس.',
        'أطباق رئيسية',
        42.00,
        'غير متوفر',
        'uploads/pasta.jpg'
    ),
    (
        'مشروبات وموهيتو متنوعة',
        'تشكيلة منعشة من المشروبات الباردة والسموذي المنكه بالبطيخ، النعناع، والليمون.',
        'مشروبات',
        21.00,
        'متوفر',
        'uploads/assorted-drinks.jpg'
    ),
    (
        'عصائر فواكه طازجة',
        'عصائر طبيعية معصورة يومياً من البرتقال والفواكه الاستوائية الطازجة بدون سكر مضاف.',
        'مشروبات',
        16.50,
        'متوفر',
        'uploads/fruit-juices.jpg'
    ),
    (
        'كولا مثلجة',
        'مشروب غازي بارد يقدم مع الثلج والليمون لانتعاش مثالي مع الوجبات.',
        'مشروبات',
        8.00,
        'غير متوفر',
        'uploads/cola-drink.jpg'
    ),
    (
        'تشيز كيك بالتوت المشكل',
        'كيكة جبن كريمية ناعمة مغطاة بصوص التوت الأحمر مع حبات التوت الأحمر والأزرق الطازجة.',
        'حلويات',
        27.00,
        'متوفر',
        'uploads/berry-cake.jpg'
    ),
    (
        'حلى الكاسات بالكاكاو والنعناع',
        'طبقات كريمية ناعمة مزينة ببودرة الكاكاو وأوراق النعناع الطازجة تقدم في كأس أنيق.',
        'حلويات',
        23.00,
        'متوفر',
        'uploads/dessert-cup.jpg'
    );