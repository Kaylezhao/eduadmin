<?php
declare(strict_types=1);

namespace app\admin\service;

use app\admin\model\Admin;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use think\exception\ValidateException;

/**
 * 认证服务
 */
class AuthService
{
    /**
     * Token有效期（秒）
     */
    protected int $expire = 28800; // 8小时

    /**
     * 密钥
     */
    protected string $secret;

    public function __construct()
    {
        $this->secret = config('app.jwt_secret', '');

        // 生产安全强制：JWT_SECRET 必须配置且长度不低于 32 位
        if (empty($this->secret) || strlen($this->secret) < 32) {
            throw new \RuntimeException(
                'JWT_SECRET 未配置或长度不足 32 位，请在 .env 中设置安全的随机密钥。' .
                '生成方式: php -r "echo bin2hex(random_bytes(32));"'
            );
        }
    }

    /**
     * 登录
     */
    public function login(string $username, string $password, string $ip): array
    {
        $admin = Admin::findByUsername($username);
        
        if (!$admin) {
            throw new ValidateException('用户名或密码错误');
        }

        if (!$admin->verifyPassword($password)) {
            throw new ValidateException('用户名或密码错误');
        }

        if ($admin->status !== 1) {
            throw new ValidateException('账号已被禁用');
        }

        // 更新登录信息
        $admin->updateLoginInfo($ip);

        // 生成Token
        $token = $this->generateToken($admin);

        return [
            'token' => $token,
            'expire' => $this->expire,
            'admin' => [
                'id' => $admin->id,
                'username' => $admin->username,
                'nickname' => $admin->nickname,
                'avatar' => $admin->avatar,
                'roles' => $admin->roles->column('code'),
            ],
        ];
    }

    /**
     * 生成Token
     */
    public function generateToken(Admin $admin): string
    {
        $time = time();
        $payload = [
            'iss' => 'eduadmin',  // 签发者
            'iat' => $time,      // 签发时间
            'exp' => $time + $this->expire,  // 过期时间
            'sub' => $admin->id,  // 用户ID
            'username' => $admin->username,
        ];

        return JWT::encode($payload, $this->secret, 'HS256');
    }

    /**
     * 解析Token
     */
    public function parseToken(string $token): object
    {
        try {
            return JWT::decode($token, new Key($this->secret, 'HS256'));
        } catch (\Exception $e) {
            throw new ValidateException('Token无效或已过期');
        }
    }

    /**
     * 验证Token并获取管理员
     */
    public function verifyToken(string $token): Admin
    {
        $payload = $this->parseToken($token);
        
        $admin = Admin::find($payload->sub);
        
        if (!$admin || $admin->status !== 1) {
            throw new ValidateException('用户不存在或已被禁用');
        }

        return $admin;
    }

    /**
     * 刷新Token
     */
    public function refreshToken(string $token): string
    {
        $payload = $this->parseToken($token);
        $admin = Admin::find($payload->sub);
        
        if (!$admin) {
            throw new ValidateException('用户不存在');
        }

        return $this->generateToken($admin);
    }

    /**
     * 登出
     */
    public function logout(string $token): void
    {
        // 可以将token加入黑名单（可选）
        cache('blacklist_token:' . md5($token), true, $this->expire);
    }

    /**
     * 检查token是否在黑名单
     */
    public function isBlacklisted(string $token): bool
    {
        return cache('blacklist_token:' . md5($token)) !== null;
    }
}
