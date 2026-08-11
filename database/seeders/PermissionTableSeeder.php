<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class PermissionTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $permissions = [
           'permission-list',
           'permission-create',
           'permission-edit',
           'permission-show',
           'permission-delete',

           //role
           'role-list',
           'role-create',
           'role-edit',
           'role-show',
           'role-delete',
           'user-list',
           'user-create',
           'user-edit',
           'user-show',
           'user-delete',

           //make
           'make-list',
           'make-create',
           'make-edit',
           'make-show',
           'make-delete',

           //model
           'model-list',
           'model-create',
           'model-edit',
           'model-show',
           'model-delete',

           //package
           'package-list',
           'package-create',
           'package-edit',
           'package-show',
           'package-delete',

           //field
           'field-list',
           'field-create',
           'field-edit',
           'field-show',
           'field-delete',

           //stock
           'stock-list',
           'stock-create',
           'stock-edit',
           'stock-show',
           'stock-delete',

           //section
           'section-list',
           'section-create',
           'section-edit',
           'section-show',
           'section-delete',

           //contact
           'contact-list',
           'contact-show',
           'contact-delete',

           //lead
           'lead-list',
           'lead-show',
           'lead-delete',

           //audit
           'audit-report',

           //server
           'server-report',

           //monitor-dashboard
           'monitor-dashboard',

           //blog
           'blog-list',
           'blog-create',
           'blog-edit',
           'blog-show',
           'blog-delete',

           //blog-category
           'blog-category-list',
           'blog-category-create',
           'blog-category-edit',
           'blog-category-show',
           'blog-category-delete',

           //blog-comment
           'blog-comment-list',
           'blog-comment-create',
           'blog-comment-edit',
           'blog-comment-show',
           'blog-comment-delete',
        ];

        foreach ($permissions as $permission) {
             Permission::firstOrCreate(['name' => $permission]);
        }
    }
}
