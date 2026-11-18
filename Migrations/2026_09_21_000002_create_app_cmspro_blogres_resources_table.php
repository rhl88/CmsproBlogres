<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * 建站资源主表迁移
 *
 * 资源以「外链 + 说明」为主：下载地址指向作者或发布方的官方地址，
 * 本站不托管第三方资源包，避免授权与版权风险（文件字段用于自有资源上传）。
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('app_cmspro_blogres_resources')) {
            return;
        }

        Schema::create('app_cmspro_blogres_resources', function (Blueprint $table) {
            $table->bigIncrements('id')->comment('主键ID');
            $table->unsignedBigInteger('category_id')->nullable()->comment('分类ID，关联 app_cmspro_blogres_categories 表');
            $table->string('title', 150)->comment('资源名称');
            $table->text('description')->nullable()->comment('资源简介');
            $table->string('cover', 500)->nullable()->comment('封面图地址');
            $table->string('demo_url', 500)->nullable()->comment('演示地址');
            $table->string('download_url', 1000)->nullable()->comment('下载地址（外链）');
            $table->string('file_path', 500)->nullable()->comment('本站文件路径（自有资源，可为空）');
            $table->string('version', 50)->nullable()->comment('版本号');
            $table->string('license', 100)->nullable()->comment('授权方式（如 MIT/免费/商业授权）');
            $table->string('author_name', 100)->nullable()->comment('作者/提供方名称');
            $table->string('author_url', 500)->nullable()->comment('作者/提供方主页');
            $table->string('tags', 255)->nullable()->comment('标签，逗号分隔');
            $table->unsignedInteger('download_count')->default(0)->comment('下载次数');
            $table->unsignedInteger('view_count')->default(0)->comment('浏览次数');
            $table->unsignedTinyInteger('is_recommend')->default(0)->comment('是否推荐：0-否 1-是');
            $table->unsignedInteger('sort')->default(0)->comment('排序值，越小越靠前');
            $table->unsignedTinyInteger('status')->default(1)->comment('状态：0-下架 1-上架');
            $table->timestamp('create_time')->nullable()->comment('创建时间');
            $table->timestamp('update_time')->nullable()->comment('更新时间');

            $table->index('category_id');
            $table->index('status');
            $table->index('is_recommend');
            $table->index('sort');
        });

        if (DB::connection()->getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE `app_cmspro_blogres_resources` COMMENT '建站资源表'");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('app_cmspro_blogres_resources');
    }
};