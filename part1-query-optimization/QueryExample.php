<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Contracts\Pagination\Paginator;
use Illuminate\Support\Facades\Cache;

class QueryExample
{


  public function search(Request $request)
  {
    $tenantId = $request->input('tenant_id');
    $keyword = $request->input('keyword');

    $users = User::select('id', 'name')
      ->where('tenant_id', $tenantId)
      ->whereHas('formOptions', function ($q) use ($keyword) {
        $q->where('label', 'like', "%{$keyword}%");
      })
      ->with(['formOptions' => function ($q) use ($keyword) {
        $q->where('label', 'like', "%{$keyword}%")
          ->select('id', 'label');
      }])->paginate(50);


    //Optimized Query with Meilisearch + Eloquent
    $optionIds = FormOption::search($keyword)->take(500)->get()->pluck('id');

    $users = User::query()
      ->where('tenant_id', $tenantId)
      ->whereHas('formData', function ($q) use ($optionIds) {
        $q->whereIn('option_id', $optionIds);
      })
      ->with(['formOptions' => function ($q) use ($optionIds) {
        $q->whereIn('id', $optionIds)->select('id', 'label');
      }])
      ->select('id', 'name')
      ->paginate(50);

    //Query Result Caching (Redis):
     $page = $request->input('page');

    $cacheKey = "tenant:{$tenantId}:search:{$keyword}:page:{$page}";
    return Cache::remember($cacheKey, 300, function () use ($tenantId, $keyword) {
      return User::query()
        ->where('tenant_id', $tenantId)
        ->whereHas('formOptions', fn($q) => $q->where('label', 'like', "%{$keyword}%"))
        ->with(['formOptions' => fn($q) => $q->where('label', 'like', "%{$keyword}%")->select('id', 'label')])
        ->select('id', 'name')
        ->paginate(50);
    });


    return response()->json($users);
  }
}
