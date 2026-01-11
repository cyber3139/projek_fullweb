projek_fullweb/
├─ public/
│  ├─ index.php
│  ├─ .htaccess
│  ├─ assets/
│  │  ├─ css/style.css
│  │  ├─ js/main.js
│  │  └─ img/logo.png
│  └─ uploads/
├─ app/
│  ├─ config/config.php
│  ├─ core/
│  │  ├─ db.php
│  │  ├─ auth.php
│  │  ├─ rbac.php
│  │  ├─ request.php
│  │  ├─ csrf.php
│  │  └─ pagination.php
│  ├─ models/
│  │  ├─ User.php
│  │  ├─ News.php
│  │  ├─ Testimonial.php
│  │  ├─ MarketItem.php
│  │  └─ Setting.php
│  ├─ controllers/
│  │  ├─ FrontController.php
│  │  ├─ AuthController.php
│  │  ├─ UserController.php
│  │  ├─ NewsController.php
│  │  ├─ TestimonialController.php
│  │  ├─ MarketController.php
│  │  └─ SettingController.php
│  └─ views/
│     ├─ layouts/
│     │  ├─ header.php
│     │  ├─ navbar.php
│     │  └─ footer.php
│     ├─ front/
│     │  ├─ home.php
│     │  ├─ services.php
│     │  ├─ berita_list.php
│     │  ├─ berita_detail.php
│     │  ├─ testimonials.php
│     │  ├─ market_list.php
│     │  ├─ market_detail.php
│     │  └─ contact.php
│     └─ admin/
│        ├─ dashboard.php
│        ├─ login.php
│        ├─ users/
│        │  ├─ index.php
│        │  ├─ create.php
│        │  └─ edit.php
│        ├─ news/
│        │  ├─ index.php
│        │  ├─ create.php
│        │  └─ edit.php
│        ├─ testimonials/
│        │  ├─ index.php
│        │  ├─ create.php
│        │  └─ edit.php
│        ├─ market/
│        │  ├─ index.php
│        │  ├─ create.php
│        │  └─ edit.php
│        └─ settings/
│           └─ general.php
├─ sql/
│  └─ schema.sql
├─ storage/
│  ├─ logs/app.log
│  └─ cache/
└─ README.md