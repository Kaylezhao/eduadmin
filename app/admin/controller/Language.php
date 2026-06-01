<?php
declare(strict_types=1);

namespace app\admin\controller;

use app\admin\model\Language as LanguageModel;
use app\admin\model\Translation;
use app\admin\service\TranslateService;
use think\exception\ValidateException;
use think\facade\Db;

/**
 * 多语言管理控制器
 */
class Language extends BaseController
{
    /**
     * 列表页面
     */
    public function index()
    {
        return view('language/index');
    }

    /**
     * 语言列表数据 (API)
     */
    public function list()
    {
        [$page, $limit] = $this->getPageParams();
        $status  = $this->request->param('status', '');
        $keyword = $this->request->param('keyword/s', '');

        $query = LanguageModel::order('sort', 'asc')->order('id', 'asc');

        if ($status !== '') {
            $query->where('status', $status);
        }

        if ($keyword !== '') {
            $query->whereLike('name|code', "%{$keyword}%");
        }

        $list = $query->paginate($limit, false, ['page' => $page]);

        return $this->paginate($list);
    }

    /**
     * 语言详情
     */
    public function read($id)
    {
        $language = LanguageModel::find($id);
        if (!$language) {
            return $this->error('语言不存在');
        }

        return $this->success($language);
    }

    /**
     * 创建语言
     */
    public function save()
    {
        $data = $this->request->post();

        try {
            validate(\app\admin\validate\LanguageValidate::class)->check($data);
        } catch (ValidateException $e) {
            return $this->error($e->getError());
        }

        // 检查语言代码是否已存在
        $exists = LanguageModel::where('code', $data['code'])->find();
        if ($exists) {
            return $this->error('语言代码已存在');
        }

        // 如果是第一个语言，设为默认
        $count = LanguageModel::count();
        if ($count === 0) {
            $data['is_default'] = 1;
        }

        $language = LanguageModel::create($data);

        // 记录日志
        $this->log('创建语言', "创建了语言: {$data['name']}");

        return $this->success($language, '创建成功');
    }

    /**
     * 更新语言
     */
    public function update($id)
    {
        $language = LanguageModel::find($id);
        if (!$language) {
            return $this->error('语言不存在');
        }

        $data = $this->request->put();

        try {
            validate(\app\admin\validate\LanguageValidate::class)->scene('update')->check($data);
        } catch (ValidateException $e) {
            return $this->error($e->getError());
        }

        // 检查语言代码是否已被其他语言使用
        if (isset($data['code']) && $data['code'] !== $language->code) {
            $exists = LanguageModel::where('code', $data['code'])->where('id', '<>', $id)->find();
            if ($exists) {
                return $this->error('语言代码已存在');
            }
        }

        $language->save($data);

        // 记录日志
        $this->log('更新语言', "更新了语言: {$language->name}");

        return $this->success($language, '更新成功');
    }

    /**
     * 删除语言
     */
    public function delete($id)
    {
        $language = LanguageModel::find($id);
        if (!$language) {
            return $this->error('语言不存在');
        }

        // 默认语言不能删除
        if ($language->is_default) {
            return $this->error('默认语言不能删除');
        }

        $languageName = $language->name;
        
        // 事务保护：删除语言 + 清除翻译数据
        Db::transaction(function () use ($language) {
            $language->delete();
            Translation::where('lang_code', $language->code)->delete();
        });

        // 记录日志
        $this->log('删除语言', "删除了语言: {$languageName}");

        return $this->success(null, '删除成功');
    }

    /**
     * 设置默认语言
     */
    public function setDefault($id)
    {
        $language = LanguageModel::find($id);
        if (!$language) {
            return $this->error('语言不存在');
        }

        // 取消其他默认语言
        LanguageModel::where('is_default', 1)->update(['is_default' => 0]);

        // 设置当前为默认
        $language->is_default = 1;
        $language->status = 1;
        $language->save();

        // 记录日志
        $this->log('设置默认语言', "设置默认语言: {$language->name}");

        return $this->success(null, '设置成功');
    }

    /**
     * 翻译管理页面
     */
    public function translation()
    {
        $langCode = $this->request->param('lang_code', '');
        
        // 获取可用语言
        $langs = TranslateService::getAvailableLangs();
        
        // 如果没有指定语言且没有可用语言，返回错误
        if (empty($langs)) {
            return $this->error('请先添加语言');
        }
        
        // 如果没有指定语言，使用第一个非默认语言
        if (empty($langCode)) {
            $defaultLang = TranslateService::getDefaultLang();
            foreach ($langs as $lang) {
                if ($lang['code'] !== $defaultLang) {
                    $langCode = $lang['code'];
                    break;
                }
            }
            if (empty($langCode)) {
                $langCode = $langs[0]['code'];
            }
        }
        
        return view('language/translation', [
            'langCode' => $langCode,
            'langs' => $langs,
        ]);
    }

    /**
     * 获取翻译列表
     */
    public function translationList()
    {
        $langCode = $this->request->param('lang_code', '');
        $module = $this->request->param('module', '');
        $keyword = $this->request->param('keyword', '');
        [$page, $limit] = $this->getPageParams();
        
        if (empty($langCode)) {
            return $this->error('请指定语言');
        }
        
        // 获取默认语言作为参照
        $defaultLang = TranslateService::getDefaultLang();
        
        $query = Translation::where('lang_code', $langCode)
            ->where('app', 'admin');
        
        if ($module) {
            $query->where('module', $module);
        }
        
        if ($keyword) {
            $query->where('lang_key', 'like', "%{$keyword}%");
        }
        
        $list = $query->paginate($limit, false, ['page' => $page]);
        
        // 获取默认语言翻译作为参照
        $defaultTranslations = [];
        if ($langCode !== $defaultLang) {
            // 批量查询默认翻译，避免N+1
            $modules = array_unique(array_column($list->items(), 'module'));
            $keys = [];
            foreach ($list->items() as $item) {
                $keys[] = [$item['module'], $item['lang_key']];
            }
            
            $defaultList = Translation::where('lang_code', $defaultLang)
                ->where('app', 'admin')
                ->where(function ($q) use ($keys) {
                    foreach ($keys as $k) {
                        $q->whereOr(function ($sq) use ($k) {
                            $sq->where('module', $k[0])->where('lang_key', $k[1]);
                        });
                    }
                })
                ->select();
            
            foreach ($defaultList as $dl) {
                $defaultTranslations[$dl->module . '.' . $dl->lang_key] = $dl->lang_value;
            }
        }
        
        return $this->paginate($list, [
            'defaultLang' => $defaultLang,
            'defaultTranslations' => $defaultTranslations,
        ]);
    }

    /**
     * 保存翻译
     */
    public function saveTranslation()
    {
        $id = $this->request->param('id', 0);
        $langValue = $this->request->param('lang_value', '');
        
        $translation = Translation::find($id);
        if (!$translation) {
            return $this->error('翻译不存在');
        }
        
        $translation->lang_value = $langValue;
        $translation->save();
        
        return $this->success(null, '保存成功');
    }

    /**
     * 批量保存翻译
     */
    public function batchSaveTranslation()
    {
        $data = $this->request->post();
        
        if (empty($data['translations']) || !is_array($data['translations'])) {
            return $this->error('没有要保存的翻译');
        }
        
        foreach ($data['translations'] as $id => $value) {
            Translation::where('id', $id)->update(['lang_value' => $value]);
        }
        
        $this->log('批量更新翻译', "更新了 " . count($data['translations']) . " 条翻译");
        
        return $this->success(null, '保存成功');
    }

    /**
     * 切换语言
     */
    public function switch()
    {
        $langCode = $this->request->param('lang_code', '');
        
        if (empty($langCode)) {
            return $this->error('请指定语言');
        }
        
        $result = TranslateService::switchLang($langCode);
        
        if (!$result) {
            return $this->error('语言不存在或已禁用');
        }
        
        return $this->success([
            'langCode' => $langCode,
        ], '语言切换成功');
    }

    /**
     * 获取当前语言翻译（给前端使用）
     */
    public function getTranslations()
    {
        $translations = TranslateService::getAllForFrontend();
        $availableLangs = TranslateService::getAvailableLangs();
        $currentLang = TranslateService::getCurrentLang();
        
        return $this->success([
            'translations' => $translations,
            'availableLangs' => $availableLangs,
            'currentLang' => $currentLang,
        ]);
    }

    /**
     * 导出翻译模板 (CSV)
     */
    public function exportTemplate()
    {
        $langCode = $this->request->param('lang_code', 'en');
        
        // 获取默认语言的翻译作为模板
        $defaultLang = TranslateService::getDefaultLang();
        $list = Translation::where('lang_code', $defaultLang)
            ->where('app', 'admin')
            ->select();
        
        if ($list->isEmpty()) {
            return $this->error('没有可导出的翻译模板数据');
        }
        
        // 生成 CSV 内容
        $output = fopen('php://temp', 'r+');
        fwrite($output, "\xEF\xBB\xBF");
        fputcsv($output, ['module', 'lang_key', 'default_value', 'lang_value']);
        
        foreach ($list as $item) {
            fputcsv($output, [
                $item->module,
                $item->lang_key,
                $item->lang_value,
                '',
            ]);
        }
        
        rewind($output);
        $csvContent = stream_get_contents($output);
        fclose($output);
        
        $filename = "translation_template_{$langCode}.csv";
        
        return response($csvContent, 200, [
            'Content-Type'        => 'text/csv; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control'       => 'no-cache',
        ]);
    }

    /**
     * 导入翻译
     */
    public function importTranslation()
    {
        $langCode = $this->request->param('lang_code', '');
        
        if (empty($langCode)) {
            return $this->error('请指定语言');
        }
        
        $data = $this->request->post();
        
        if (empty($data['translations']) || !is_array($data['translations'])) {
            return $this->error('没有要导入的翻译');
        }
        
        $count = 0;
        foreach ($data['translations'] as $item) {
            if (empty($item['lang_value'])) {
                continue;
            }
            
            Translation::updateOrCreate(
                [
                    'lang_code' => $langCode,
                    'app' => 'admin',
                    'module' => $item['module'] ?? 'common',
                    'lang_key' => $item['key'],
                ],
                [
                    'lang_value' => $item['lang_value'],
                ]
            );
            $count++;
        }
        
        $this->log('导入翻译', "导入了 {$count} 条翻译到 {$langCode}");
        
        return $this->success(['count' => $count], '导入成功');
    }
}
