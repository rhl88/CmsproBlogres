<?php

namespace App\Apps\CmsproBlogres\Models;

use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * 建站资源模型
 *
 * 对应表：app_cmspro_blogres_resources
 */
class Resource extends BaseModel
{
    protected $table = 'app_cmspro_blogres_resources';

    public const CREATED_AT = 'create_time';

    public const UPDATED_AT = 'update_time';

    /**
     * 上架状态常量
     */
    public const STATUS_OFF = 0; // 下架
    public const STATUS_ON = 1;  // 上架

    protected $fillable = [
        'category_id',
        'title',
        'description',
        'cover',
        'demo_url',
        'download_url',
        'file_path',
        'version',
        'license',
        'author_name',
        'author_url',
        'tags',
        'download_count',
        'view_count',
        'is_recommend',
        'sort',
        'status',
    ];

    protected $casts = [
        'category_id' => 'integer',
        'download_count' => 'integer',
        'view_count' => 'integer',
        'is_recommend' => 'integer',
        'sort' => 'integer',
        'status' => 'integer',
        'create_time' => 'datetime:Y-m-d H:i:s',
        'update_time' => 'datetime:Y-m-d H:i:s',
    ];

    /**
     * 关联分类（多对一）
     *
     * @return BelongsTo
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id', 'id');
    }

    /**
     * 仅查询上架的资源作用域
     *
     * @param  \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeActive($query)
    {
        return $query->where('status', self::STATUS_ON);
    }

    /**
     * 推荐优先 + 排序值排序作用域
     *
     * @param  \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeOrdered($query)
    {
        return $query->orderByDesc('is_recommend')
            ->orderBy('sort', 'asc')
            ->orderByDesc('id');
    }

    /**
     * 标签数组（将逗号分隔的 tags 拆为数组）
     *
     * @return array<int,string>
     */
    public function getTagListAttribute(): array
    {
        if (empty($this->tags)) {
            return [];
        }

        $tags = array_map('trim', explode(',', $this->tags));

        return array_values(array_filter($tags, fn ($tag) => $tag !== ''));
    }
}