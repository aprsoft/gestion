<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Title
    |--------------------------------------------------------------------------
    |
    | Here you can change the default title of your admin panel.
    |
    | For detailed instructions you can look the title section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Basic-Configuration
    |
    */

    'title' => 'AdminLTE 3',
    'title_prefix' => '',
    'title_postfix' => '',

    /*
    |--------------------------------------------------------------------------
    | Favicon
    |--------------------------------------------------------------------------
    |
    | Here you can activate the favicon.
    |
    | For detailed instructions you can look the favicon section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Basic-Configuration
    |
    */

    'use_ico_only' => false,
    'use_full_favicon' => false,

    /*
    |--------------------------------------------------------------------------
    | Google Fonts
    |--------------------------------------------------------------------------
    |
    | Here you can allow or not the use of external google fonts. Disabling the
    | google fonts may be useful if your admin panel internet access is
    | restricted somehow.
    |
    | For detailed instructions you can look the google fonts section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Basic-Configuration
    |
    */

    'google_fonts' => [
        'allowed' => true,
    ],

    /*
    |--------------------------------------------------------------------------
    | Admin Panel Logo
    |--------------------------------------------------------------------------
    |
    | Here you can change the logo of your admin panel.
    |
    | For detailed instructions you can look the logo section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Basic-Configuration
    |
    */

    // 'logo' => '<b>Admin</b>LTE',
    // 'logo_img' => 'vendor/adminlte/dist/img/AdminLTELogo.png',
    // 'logo_img_class' => 'brand-image img-circle elevation-3',
    // 'logo_img_xl' => null,
    // 'logo_img_xl_class' => 'brand-image-xs',
    // 'logo_img_alt' => 'Admin Logo',

    'logo' =>  (env('APP_DEBUG') == true) ? '<b style="color:red;">DESARROLLO</b>' : '<div class="px-3"><b>Apr</b>soft</div>',
    // 'logo' => '<b>Apr</b>soft v8.0',
    'logo_img' =>  (env('APP_DEBUG') == true) ? 'imagenes/gota-de-agua.png' : 'imagenes/gota-de-agua.png',
    // 'logo_img' => 'img/gota4.png',
    'logo_img_class' => 'brand-image img-circle elevation-3',
    'logo_img_xl' => null,
    'logo_img_xl_class' => 'brand-image-xs',
    'logo_img_alt' => 'Admin Logo',

    /*
    |--------------------------------------------------------------------------
    | Authentication Logo
    |--------------------------------------------------------------------------
    |
    | Here you can setup an alternative logo to use on your login and register
    | screens. When disabled, the admin panel logo will be used instead.
    |
    | For detailed instructions you can look the auth logo section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Basic-Configuration
    |
    */

    'auth_logo' => [
        'enabled' => false,
        'img' => [
            'path' => 'vendor/adminlte/dist/img/AdminLTELogo.png',
            'alt' => 'Auth Logo',
            'class' => '',
            'width' => 50,
            'height' => 50,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Preloader Animation
    |--------------------------------------------------------------------------
    |
    | Here you can change the preloader animation configuration. Currently, two
    | modes are supported: 'fullscreen' for a fullscreen preloader animation
    | and 'cwrapper' to attach the preloader animation into the content-wrapper
    | element and avoid overlapping it with the sidebars and the top navbar.
    |
    | For detailed instructions you can look the preloader section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Basic-Configuration
    |
    */

    'preloader' => [
        'enabled' => false,
        'mode' => 'fullscreen',
        'img' => [
            'path' => 'vendor/adminlte/dist/img/AdminLTELogo.png',
            'alt' => 'AdminLTE Preloader Image',
            'effect' => 'animation__shake',
            'width' => 60,
            'height' => 60,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | User Menu
    |--------------------------------------------------------------------------
    |
    | Here you can activate and change the user menu.
    |
    | For detailed instructions you can look the user menu section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Basic-Configuration
    |
    */

    'usermenu_enabled' => true,
    'usermenu_header' => false,
    'usermenu_header_class' => 'bg-primary',
    'usermenu_image' => false,
    'usermenu_desc' => false,
    'usermenu_profile_url' => false,

    /*
    |--------------------------------------------------------------------------
    | Layout
    |--------------------------------------------------------------------------
    |
    | Here we change the layout of your admin panel.
    |
    | For detailed instructions you can look the layout section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Layout-and-Styling-Configuration
    |
    */

    'layout_topnav' => null,
    'layout_boxed' => null,
    'layout_fixed_sidebar' => null,
    'layout_fixed_navbar' => null,
    'layout_fixed_footer' => null,
    'layout_dark_mode' => null,

    /*
    |--------------------------------------------------------------------------
    | Authentication Views Classes
    |--------------------------------------------------------------------------
    |
    | Here you can change the look and behavior of the authentication views.
    |
    | For detailed instructions you can look the auth classes section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Layout-and-Styling-Configuration
    |
    */

    'classes_auth_card' => 'card-outline card-primary',
    'classes_auth_header' => '',
    'classes_auth_body' => '',
    'classes_auth_footer' => '',
    'classes_auth_icon' => '',
    'classes_auth_btn' => 'btn-flat btn-primary',

    /*
    |--------------------------------------------------------------------------
    | Admin Panel Classes
    |--------------------------------------------------------------------------
    |
    | Here you can change the look and behavior of the admin panel.
    |
    | For detailed instructions you can look the admin panel classes here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Layout-and-Styling-Configuration
    |
    */

    'classes_body' => '',
    'classes_brand' => '',
    'classes_brand_text' => '',
    'classes_content_wrapper' => '',
    'classes_content_header' => '',
    'classes_content' => '',
    'classes_sidebar' => 'sidebar-dark-success elevation-4',
    'classes_sidebar_nav' => '',
    'classes_topnav' => 'navbar-white navbar-light',
    'classes_topnav_nav' => 'navbar-expand',
    'classes_topnav_container' => 'container',

    /*
    |--------------------------------------------------------------------------
    | Sidebar
    |--------------------------------------------------------------------------
    |
    | Here we can modify the sidebar of the admin panel.
    |
    | For detailed instructions you can look the sidebar section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Layout-and-Styling-Configuration
    |
    */

    'sidebar_mini' => 'lg',
    'sidebar_collapse' => true,
    'sidebar_collapse_auto_size' => false,
    'sidebar_collapse_remember' => false,
    'sidebar_collapse_remember_no_transition' => true,
    'sidebar_scrollbar_theme' => 'os-theme-light',
    'sidebar_scrollbar_auto_hide' => 'l',
    'sidebar_nav_accordion' => true,
    'sidebar_nav_animation_speed' => 300,

    /*
    |--------------------------------------------------------------------------
    | Control Sidebar (Right Sidebar)
    |--------------------------------------------------------------------------
    |
    | Here we can modify the right sidebar aka control sidebar of the admin panel.
    |
    | For detailed instructions you can look the right sidebar section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Layout-and-Styling-Configuration
    |
    */

    'right_sidebar' => false,
    'right_sidebar_icon' => 'fas fa-cogs',
    'right_sidebar_theme' => 'dark',
    'right_sidebar_slide' => true,
    'right_sidebar_push' => true,
    'right_sidebar_scrollbar_theme' => 'os-theme-light',
    'right_sidebar_scrollbar_auto_hide' => 'l',

    /*
    |--------------------------------------------------------------------------
    | URLs
    |--------------------------------------------------------------------------
    |
    | Here we can modify the url settings of the admin panel.
    |
    | For detailed instructions you can look the urls section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Basic-Configuration
    |
    */

    'use_route_url' => false,
    'dashboard_url' => '/',
    'logout_url' => 'logout',
    'login_url' => 'login',
    'register_url' => 'register',
    'password_reset_url' => 'password/reset',
    'password_email_url' => 'password/email',
    'profile_url' => false,
    'disable_darkmode_routes' => false,

    /*
    |--------------------------------------------------------------------------
    | Laravel Asset Bundling
    |--------------------------------------------------------------------------
    |
    | Here we can enable the Laravel Asset Bundling option for the admin panel.
    | Currently, the next modes are supported: 'mix', 'vite' and 'vite_js_only'.
    | When using 'vite_js_only', it's expected that your CSS is imported using
    | JavaScript. Typically, in your application's 'resources/js/app.js' file.
    | If you are not using any of these, leave it as 'false'.
    |
    | For detailed instructions you can look the asset bundling section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Other-Configuration
    |
    */

    'laravel_asset_bundling' => false,
    'laravel_css_path' => 'css/app.css',
    'laravel_js_path' => 'js/app.js',

    /*
    |--------------------------------------------------------------------------
    | Menu Items
    |--------------------------------------------------------------------------
    |
    | Here we can modify the sidebar/top navigation of the admin panel.
    |
    | For detailed instructions you can look here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Menu-Configuration
    |
    */

    'menu' => [
        [
            'type' => 'fullscreen-widget',
            'topnav_right' => true,
        ],
        [
            'text'       => 'Clientes',
            'route'      => 'customers.index',
            'icon_color' => 'white',
            'icon'       => 'fa-solid fa-users',
        ],
        [
            'text'       => 'Contratos',
            // 'route'      => 'contracts.index,1',
            'url'      => '/contratos/1',
            'icon_color' => 'grey',
            'icon'       => 'fa-solid fa-file-contract',
        ],
        [
            'text'       => 'Medidores',
            'icon_color' => 'white',
            'icon'       => 'fa-regular fa-clock',
                'submenu'=> [
                    [
                        'text'       => 'Micromedidores',
                        'url'      => 'micromedidores',
                        'icon_color' => 'white',
                    ],
                    [
                        'text'       => 'Macromedidores',
                        'route'      => 'meters.macrometers.index',
                        'icon_color' => 'white',
                    ],
                    
                ]
        ],
        [
            'text'        => 'Documentos',
            'url'         => 'documentos/'.date('Y').'/año',
            'icon_color' => 'white',
            'icon'        => 'fa-regular fa-file-lines',
            // 'label'       => 4,
            // 'label_color' => 'success',
        ],
        //  [
        //     'text'        => 'Subsidios',
        //     'url'         => 'subsidios',
        //     'icon_color' => 'white',
        //     //'icon'        => 'file',
        //     // 'label'       => 4,
        //     // 'label_color' => 'success',
        // ],
        //  [
        //     'text'        => 'Convenios',
        //     'url'         => 'convenios',
        //     'icon_color' => 'white',
        //     //'icon'        => 'file',
        //     // 'label'       => 4,
        //     // 'label_color' => 'success',
        // ],

        //     [
        //     'text'        => 'Ingreso Lecturas',
        //     // 'url'         => 'ingreso-lecturas/1/medidor/1',
        //     'icon_color' => 'white',
        //     'submenu' => [
        //             [
        //                 'text'        => 'Micromedidores',
        //                 'url'         => 'ingreso-lecturas/1/medidor/1',
        //                 'icon_color' => 'white',

        //             ],
        //             [
        //                 'text'        => 'Macromedidores',
        //                 // 'url'         => 'ingreso-lecturas/'.$meter->id.'/macromedidores',
        //                             'url'         => 'ingreso-lecturas/1/macromedidores',
        //                 'icon_color' => 'white',

        //             ],
        //         ]

        // ],

           [
            'text'        => 'Caja',
            'icon_color' => 'green',
                        'icon'=>'fa-solid fa-file-invoice-dollar',
                'submenu' => [
                    [
                        'text'        => 'Pagos',
                        'route'         => 'payments.index',
                        'icon_color' => 'white',
                        'icon'=>'fa-solid fa-sack-dollar'

                    ],

                     [
                        'text' => 'Comprobantes de pago',

                        'route'  =>'paids.index',
                        'icon_color' => 'blue',
                        'icon'=>'fa-solid fa-ticket'
                    ],
                        [
                        'text' => 'Informes de caja',
                        'icon_color' => 'white',
                         'url'  =>'informe/null/caja',
                         'icon'=>'fa-duotone fa-solid fa-file',
                    ],

                    //     [
                    //     'text' => 'Egresos',
                    //     'icon_color' => 'blue',
                    //      'url'  =>'egresos/listado',

                    // ],
                    //  [
                    //     'text'        => 'Abonos',
                    //     'url'         => 'abonos',
                    //     'icon_color' => 'white',

                    // ],


                 ],
            ],


        [ //inicio text 'administracion'
            'text'    => 'Gestion',
            'icon_color' => 'yellow',
            'icon'    => 'fa-solid fa-handshake',
            'submenu' => [
                [
                    'text'        => 'I. Lecturas c/ Facturacion',
                    // 'url'         => 'ingreso-lecturas/1/medidor/2',
                    'route'         => 'documents.consumption.create',
                        'icon_color' => 'green',
                    //'icon'        => 'file',
                    // 'label'       => 4,
                    // 'label_color' => 'success',
                ],
                [
                        'text'       => 'Corte Suministro',
                        'route'      => 'meters.cut.index',
                        'icon_color' => 'white',
                    ],

                [
                    'text' => 'Morosos',
                    'route' => 'meters.micrometers.defaulters.index',
                    'icon_color' => 'red',
                ],
                [
                    'text' => 'Subsidios',
                    'url'  => 'subsidios',
                    'icon_color' => 'blue',
                ],
                // [
                //     'text' => 'orden de corte',
                //     'url'  => 'listado/ordenes-corte',
                // ],
                /*  [
                    'text' => 'Descargas',
                    'url'  => 'descargas/opciones',
                ],*/
                //   [
                //     'text' => 'Validaciones',
                //     'url'  => 'validaciones',
                // ],


                //   [
                //     'text'        => 'I.Lecturas Macromedidores',
                //     // 'url'         => 'ingreso-lecturas/'.$meter->id.'/macromedidores',
                //     'url'         => 'ingreso-lecturas/1/macromedidores',
                //     'icon_color' => 'white',

                // ],
                    [
                    'text' => 'Servicios',
                    'url'  => 'servicios',
                ],


            ],
        ],

        [ //inicio text 'administracion'
            'text'    => 'Administracion',
            'icon_color' => 'red',
            'icon'    => 'fa-solid fa-gear',
            'submenu' => [
                // [
                //     'text'        => 'Respuestas API',
                //     // 'url'         => 'ingreso-lecturas/1/medidor/2',
                //     'url'         => 'ingreso-lecturas',
                //     'icon_color' => 'white',
                //     'icon'        => 'fa-solid fa-reply-all',
                //     // 'label'       => 4,
                //     // 'label_color' => 'success',
                // ],
                // [
                //     'text'        => 'Usuarios',
                //     // 'url'         => 'ingreso-lecturas/1/medidor/2',
                //     'url'         => 'ingreso-lecturas',
                //     'icon_color' => 'white',
                //     'icon'        => 'fa-solid fa-users-gear',
                //     // 'label'       => 4,
                //     // 'label_color' => 'success',
                // ],
                [
                    'text'        => 'Proveedores',
                    // 'url'         => 'ingreso-lecturas/1/medidor/2',
                    'route'         => 'suppliers.index',
                    'icon_color' => 'white',
                    'icon'        => 'fa-solid fa-users-gear',
                    // 'label'       => 4,
                    // 'label_color' => 'success',
                ],
            ],
        ],


        //  [ //inicio text 'administracion'
        //     'text'    => 'Contabilidad',
        //     'icon_color' => 'green',
        //     // 'icon'    => 'share',
        //         'submenu' => [

        //             [
        //                 'text' => 'Reporte mensual SII',
        //                 // 'url'  => 'informe/'.date('Y').'/'.date('m').'/mensual',
        //                   'url'  => 'informe/'.date('Y-m').'/mensual',
        //             ],



        //         ],
        // ],



        // [ //inicio text 'administracion'
        //     'text'    => 'Administracion',

        //     'icon_color' => 'red',
        //     // 'icon'    => 'share',
        //         'submenu' => [ //inicio submenu 'administracion'
        //                 [//inicio text 'usuarios'
        //                 'text' => 'Usuarios',
        //                 'icon'    => 'share',
        //                     'submenu' => [
        //                             [
        //                                 'text' => 'Listado',
        //                                 'url'  => 'usuarios/listado',
        //                             ],
        //                             [
        //                                 'text' => 'Crear',
        //                                 'url'  => 'register',
        //                             ],
        //                             // [
        //                             //     'text' => 'Editar',
        //                             //     'url'  => '#',
        //                             // ],
        //                             // [
        //                             //     'text' => 'Cambiar Contraseña',
        //                             //     'url'  => 'admin/settings',
        //                             //     'icon' => 'lock',
        //                             // ],
        //                     ],//fin submenu'usuarios'
        //                 ],//fin text 'usuarios'


        //                 // [//inicio text 'perfiles'
        //                 // 'text' => 'Perfiles',
        //                 // 'icon'    => 'share',
        //                 //     'submenu' => [
        //                 //         [
        //                 //             'text' => 'Roles',
        //                 //             'url'  => '#',
        //                 //         ],
        //                 //         [
        //                 //             'text' => 'Funciones',
        //                 //             'url'  => '#',
        //                 //         ],

        //                 //      ],//fin submenu'perfiles'
        //                 // ],//fin text 'perfiles'


        //     ],//fin text 'administracion'


        // ],


    ],// fin 'menu'

    /*
    |--------------------------------------------------------------------------
    | Menu Filters
    |--------------------------------------------------------------------------
    |
    | Here we can modify the menu filters of the admin panel.
    |
    | For detailed instructions you can look the menu filters section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Menu-Configuration
    |
    */

    'filters' => [
        JeroenNoten\LaravelAdminLte\Menu\Filters\GateFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\HrefFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\SearchFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\ActiveFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\ClassesFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\LangFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\DataFilter::class,
    ],

    /*
    |--------------------------------------------------------------------------
    | Plugins Initialization
    |--------------------------------------------------------------------------
    |
    | Here we can modify the plugins used inside the admin panel.
    |
    | For detailed instructions you can look the plugins section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Plugins-Configuration
    |
    */

    'plugins' => [
        'Datatables' => [
            'active' => false,
            'files' => [
                [
                    'type' => 'js',
                    'asset' => false,
                    'location' => '//cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js',
                ],
                [
                    'type' => 'js',
                    'asset' => false,
                    'location' => '//cdn.datatables.net/1.10.19/js/dataTables.bootstrap4.min.js',
                ],
                [
                    'type' => 'css',
                    'asset' => false,
                    'location' => '//cdn.datatables.net/1.10.19/css/dataTables.bootstrap4.min.css',
                ],
            ],
        ],
        'Select2' => [
            'active' => false,
            'files' => [
                [
                    'type' => 'js',
                    'asset' => false,
                    'location' => '//cdnjs.cloudflare.com/ajax/libs/select2/4.0.3/js/select2.min.js',
                ],
                [
                    'type' => 'css',
                    'asset' => false,
                    'location' => '//cdnjs.cloudflare.com/ajax/libs/select2/4.0.3/css/select2.css',
                ],
            ],
        ],
        'Chartjs' => [
            'active' => false,
            'files' => [
                [
                    'type' => 'js',
                    'asset' => false,
                    'location' => '//cdnjs.cloudflare.com/ajax/libs/Chart.js/2.7.0/Chart.bundle.min.js',
                ],
            ],
        ],
        'Sweetalert2' => [
            'active' => false,
            'files' => [
                [
                    'type' => 'js',
                    'asset' => false,
                    'location' => '//cdn.jsdelivr.net/npm/sweetalert2@8',
                ],
            ],
        ],
        'Pace' => [
            'active' => false,
            'files' => [
                [
                    'type' => 'css',
                    'asset' => false,
                    'location' => '//cdnjs.cloudflare.com/ajax/libs/pace/1.0.2/themes/blue/pace-theme-center-radar.min.css',
                ],
                [
                    'type' => 'js',
                    'asset' => false,
                    'location' => '//cdnjs.cloudflare.com/ajax/libs/pace/1.0.2/pace.min.js',
                ],
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | IFrame
    |--------------------------------------------------------------------------
    |
    | Here we change the IFrame mode configuration. Note these changes will
    | only apply to the view that extends and enable the IFrame mode.
    |
    | For detailed instructions you can look the iframe mode section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/IFrame-Mode-Configuration
    |
    */

    'iframe' => [
        'default_tab' => [
            'url' => null,
            'title' => null,
        ],
        'buttons' => [
            'close' => true,
            'close_all' => true,
            'close_all_other' => true,
            'scroll_left' => true,
            'scroll_right' => true,
            'fullscreen' => true,
        ],
        'options' => [
            'loading_screen' => 1000,
            'auto_show_new_tab' => true,
            'use_navbar_items' => true,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Livewire
    |--------------------------------------------------------------------------
    |
    | Here we can enable the Livewire support.
    |
    | For detailed instructions you can look the livewire here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Other-Configuration
    |
    */

    'livewire' => false,
];
