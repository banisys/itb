<?php

namespace App\Services\Crawler;

use App\Interfaces\Repositories\Crawler\CrawlerCategoryRepositoryInterface;
use App\Models\Crawler\CrawlerCategory;

class CrawlerCategoryService
{
    public function __construct(
        private CrawlerCategoryRepositoryInterface $modelRepository,
    ) {}

    public function list(?array $select = [], ?array $with = [],)
    {
        $request = request();
 
        list($col, $dir) = explode('|', $request->input('sort', 'id|asc'));
    
        $stage = $request->input('stage');
        $status = $request->input('status');
        $whereIn = [];
        if ($stage) {
            $whereIn['stage'] = [$stage];
        }

        if ($status) {
            $whereIn['status'] = [$status];
        }

        $list = $this->modelRepository
            ->findAll(
                whereLike: [
                    [
                        'title' => request('q'),
                        'link' => request('q'),
                        'id' => request('q')
                    ],
                ],
                where: ['bot_id' => request('bot_id')],
                whereIn: $whereIn,
                orderBy: $request->sort ? [$col => $dir] : ['id' => 'desc']
            );

        return response($list);
    }

    public function store($request): CrawlerCategory
    {
        // DB::beginTransaction();
        // try {
        $modelData = $request->only(
            'bot_id',
            'link',
            'title',
            'stage',
            'status'
        );

        $crawlerBot = $this->modelRepository->updateOrStore([
            'bot_id' => $modelData['bot_id'],
            'link' => $modelData['link']
        ], $modelData);

        // } catch (\Throwable $exception) {
        //     DB::rollBack();
        //     throw new ReportException(
        //         'store',
        //         $exception
        //     );
        // }
        // DB::commit();
        return $crawlerBot;
    }

    private function trimUrl($url)
    {
        $url = preg_replace("/https?:\/\/[^\/]+(\/.*)/", '$1', $url);
        $url = preg_replace("/\?.*$/", '', $url);
        $url = $url[0] !== '/' ?  '/' . $url : $url;
        $url = substr($url, -1) === '/' ?  rtrim($url, '/') : $url;

        return $url;
    }

    public function destroy(CrawlerCategory $crawlerCategory)
    {
        return $this->modelRepository->delete($crawlerCategory->id);
    }

    public function update($request, CrawlerCategory $crawlerBot)
    {
        // DB::beginTransaction();
        // try {

        $modelData = $request->only(
            'link',
            'title',
            'stage',
            'status'
        );

        $crawlerBot = $this->modelRepository->update($crawlerBot, $modelData);
        // } catch (\Throwable $exception) {
        //     DB::rollBack();

        //     throw new ReportException(
        //         'update',
        //         $exception
        //     );
        // }

        // DB::commit();

        return $crawlerBot;
    }
}
