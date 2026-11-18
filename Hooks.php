<?php

namespace App\Apps\CmsproBlogres;

use App\Services\HookManager;

/**
 * CmsproBlogres 钩子注册器
 *
 * 注册本应用对外暴露的扩展点：
 * - blogres.after_download：资源被下载/跳转后触发（可用于统计或限流）
 * - blogres.after_resource_status_change：资源上下架状态变更后触发
 */
class Hooks
{
    /**
     * 应用 ID 上下文（用于钩子注册时标识来源应用）
     */
    private const APP_ID_CONTEXT = 'cmspro.blogres';

    /**
     * 注册钩子点
     *
     * @param HookManager $hooks 钩子管理器
     */
    public function register(HookManager $hooks): void
    {
        $hooks->registerAction('blogres.after_download', [$this, 'onAfterDownload'], 10, self::APP_ID_CONTEXT);
        $hooks->registerAction('blogres.after_resource_status_change', [$this, 'onResourceStatusChange'], 10, self::APP_ID_CONTEXT);
    }

    /**
     * 资源下载后的回调
     *
     * @param mixed $payload 载荷（可携带资源ID）
     */
    public function onAfterDownload($payload = null): void
    {
        // Stub：当前版本无额外逻辑
    }

    /**
     * 资源状态变更后的回调
     *
     * @param mixed $payload 载荷（可携带资源ID与状态）
     */
    public function onResourceStatusChange($payload = null): void
    {
        // Stub：当前版本无额外逻辑
    }
}