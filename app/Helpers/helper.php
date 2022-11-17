<?php

if (!function_exists('pagination')) {
    function pagination($request)
    {
        $page = (isset($request['page']) && $request['page'] >= 1) ? (int)$request['page'] : 1;
        $perPage = (isset($request['perPage']) && $request['perPage'] >= 1) ? (int)$request['perPage'] : 10;
        $offset = ($page - 1) * $perPage;
        $totalPageCount = ceil($request['totalRecord'] / $perPage);

        $response = [
            'page' => $page,
            'perPage' => $perPage,
            'offset' => $offset,
            'totalPageCount' => $totalPageCount,
        ];

        return $response;
    }
}
