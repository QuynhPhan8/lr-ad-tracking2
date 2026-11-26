<?php
namespace App\Modules\Dashboard\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Cms\Services\PostQuery;
use App\ViewModels\TableComponent\Column;
use Inertia\Inertia;

class BackendDashboard extends Controller
{
    public function __construct(
        private PostQuery $postQuery,
    )
    {

    }

    public function index()
    {
        // $postCount = $this->postQuery->getPostCount();
        // $recentPosts = $this->postQuery->getRecentPosts(10);
        // $recentPostsColumns = [
        //     Column::make('id', 'ID')->width('80px'),
        //     Column::make('title', __('Tiêu đề')),
        //     Column::make('creator', __('Tác giả'))
        // ];

        return Inertia::render('Backend/Dashboard/Dashboard');
    }
}