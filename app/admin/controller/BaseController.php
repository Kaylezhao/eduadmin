<?php
declare(strict_types=1);

namespace app\admin\controller;

use think\App;
use think\exception\ValidateException;
use think\facade\Validate;
use think\Request;
use think\Response;
use app\admin\service\DataScopeService;

/**
 * 基础控制器
 */
abstract class BaseController
{
    /**
     * 应用实例
     */
    protected App $app;

    /**
     * 请求实例
     */
    protected Request $request;

    /**
     * 当前管理员
     */
    protected $admin;

    /**
     * 每页数量
     */
    protected int $pageSize = 15;

    /**
     * 最大每页数量
     */
    protected int $maxPageSize = 100;

    /**
     * 敏感字段名（日志中需脱敏）
     */
    private const SENSITIVE_FIELDS = [
        'password', 'old_password', 'new_password', 'confirm_password',
        'token', 'csrf_token', 'secret', 'api_key', 'private_key',
        'access_token', 'refresh_token', 'card_number', 'cvv',
    ];

    public function __construct(App $app)
    {
        $this->app = $app;
        $this->request = $app->request;
        $this->admin = $this->request->admin ?? null;

        // 初始化
        $this->initialize();
    }

    /**
     * 初始化
     */
    protected function initialize()
    {
        // 子类可重写
    }

    /**
     * 成功响应
     */
    protected function success($data = null, string $message = '操作成功', int $code = 200): Response
    {
        return json([
            'code' => $code,
            'message' => $message,
            'data' => $data,
        ]);
    }

    /**
     * 失败响应
     */
    protected function error(string $message = '操作失败', int $code = 400, $data = null): Response
    {
        return json([
            'code' => $code,
            'message' => $message,
            'data' => $data,
        ]);
    }

    /**
     * 分页响应
     * @param object $list 分页对象
     * @param array $extra 附加数据（如统计信息）
     */
    protected function paginate($list, array $extra = []): Response
    {
        return $this->success(array_merge([
            'list' => $list->items(),
            'total' => $list->total(),
            'page' => $list->currentPage(),
            'page_size' => $list->listRows(),
            'limit' => $list->listRows(),
            'last_page' => $list->lastPage(),
        ], $extra));
    }

    /**
     * 获取分页参数
     */
    protected function getPageParams(): array
    {
        $page = (int)$this->request->param('page', 1);
        $pageSize = (int)$this->request->param('page_size', $this->pageSize);
        
        // 限制最大页数
        $pageSize = min($pageSize, $this->maxPageSize);
        
        return [$page, $pageSize];
    }

    /**
     * 获取搜索参数
     */
    protected function getSearchParams(): array
    {
        return $this->request->param();
    }

    /**
     * 验证数据
     */
    protected function validate(array $data, string|array $validate, string $scene = ''): void
    {
        if (is_string($validate)) {
            $class = $this->app->parseClass('validate', $validate);
            $v = new $class();
        } else {
            $v = Validate::rule($validate);
        }

        if ($scene) {
            $v->scene($scene);
        }

        if (!$v->check($data)) {
            throw new ValidateException($v->getError());
        }
    }

    /**
     * 获取管理员ID
     */
    protected function getAdminId(): int
    {
        return $this->admin ? $this->admin->id : 0;
    }

    /**
     * 获取管理员名
     */
    protected function getAdminName(): string
    {
        return $this->admin ? ($this->admin->nickname ?: $this->admin->username) : '';
    }

    /**
     * 记录操作日志
     * @param string $title   操作标题
     * @param string $content 操作内容
     * @param int    $type    日志类型（0=自动推断）1登录 2登出 3创建 4更新 5删除 6其他
     * @return void
     */
    protected function log(string $title, string $content = '', int $type = 0): void
    {
        try {
            // 解析当前控制器和操作
            $controller = $this->request->controller();
            $action     = $this->request->action();

            // 从控制器名推断模块名（取最后一段，如 admin\controller\Role → Role）
            $module = $controller;

            // 自动推断日志类型
            if ($type === 0) {
                // 先按操作名判断
                if (in_array($action, ['delete', 'batchDelete', 'clear', 'destroy'])) {
                    $type = 5; // 删除
                } elseif (in_array($action, ['update', 'batchUpdate', 'toggle', 'save'])) {
                    $type = 4; // 更新
                } elseif (in_array($action, ['add', 'store', 'upload', 'create'])) {
                    $type = 3; // 创建
                } elseif (in_array(strtolower($controller), ['login'])) {
                    $type = 1; // 登录
                } else {
                    $type = 6; // 其他
                }
            }

            $data = [
                'admin_id'     => $this->admin->id ?? 0,
                'title'        => $title,
                'content'      => $content,
                'username'     => $this->getAdminName(),
                'module'       => $module,
                'controller'   => $controller,
                'action'       => $action,
                'url'          => $this->request->url(),
                'method'       => $this->request->method(),
                'params'       => json_encode($this->filterSensitiveParams($this->request->param()), JSON_UNESCAPED_UNICODE),
                'ip'           => $this->request->ip(),
                'user_agent'   => $this->request->header('user-agent') ?? '',
                'type'         => $type,
                'execute_time' => 0,
                'create_time'  => date('Y-m-d H:i:s'),
            ];

            \app\admin\model\AdminLog::create($data);
        } catch (\Throwable $e) {
            // 日志写入失败不应影响主业务，仅记录到文件日志
            \think\facade\Log::error('日志写入失败: ' . $e->getMessage() . ' at ' . $e->getFile() . ':' . $e->getLine());
        }
    }

    /**
     * 过滤敏感参数（用于日志脱敏）
     * 递归替换敏感字段的值为 *
     */
    private function filterSensitiveParams(array $params): array
    {
        array_walk_recursive($params, function (&$value, $key) {
            if (in_array(strtolower((string)$key), self::SENSITIVE_FIELDS, true)) {
                $value = '***';
            }
        });
        return $params;
    }

    /**
     * 获取数据权限服务
     */
    protected function dataScopeService(): DataScopeService
    {
        return app(DataScopeService::class);
    }

    /**
     * 应用数据权限过滤到查询
     * 
     * @param \think\db\Query $query 查询对象
     * @param string $deptAlias 部门ID字段名，默认 'dept_id'
     * @param string $adminAlias 管理员ID字段名，默认 'admin_id'
     * @return \think\db\Query
     */
    protected function applyDataScope($query, string $deptAlias = 'dept_id', string $adminAlias = 'admin_id')
    {
        if (!$this->admin) {
            return $query;
        }
        return $this->dataScopeService()->applyScope($query, $this->admin, $deptAlias, $adminAlias);
    }

    /**
     * 获取当前管理员的数据权限范围
     */
    protected function getDataScope(): int
    {
        if (!$this->admin) {
            return DataScopeService::SCOPE_SELF;
        }
        return $this->dataScopeService()->getDataScope($this->admin);
    }

    /**
     * 获取当前管理员的数据权限范围内的部门ID列表
     * @return array 空数组表示全部数据权限，[-1]表示仅本人
     */
    protected function getScopeDeptIds(): array
    {
        if (!$this->admin) {
            return [-1];
        }
        return $this->dataScopeService()->getScopeDeptIds($this->admin);
    }

    /**
     * 应用数据权限过滤（按管理员ID字段跨表过滤）
     * 
     * 适用于目标表没有 dept_id 字段，但有 admin_id 字段的场景
     * 通过 admin 表的 dept_id 字段间接过滤
     * 
     * @param \think\db\Query $query 查询对象
     * @param string $adminAlias 管理员ID字段名，默认 'admin_id'
     * @return \think\db\Query
     */
    protected function applyDataScopeByAdmin($query, string $adminAlias = 'admin_id')
    {
        if (!$this->admin) {
            return $query;
        }
        return $this->dataScopeService()->applyScopeByAdmin($query, $this->admin, $adminAlias);
    }
}
