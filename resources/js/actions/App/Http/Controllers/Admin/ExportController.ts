import {
    queryParams,
    type RouteQueryOptions,
    type RouteDefinition,
    type RouteFormDefinition,
    applyUrlDefaults,
} from './../../../../../wayfinder';
/**
 * @see \App\Http\Controllers\Admin\ExportController::index
 * @see app/Http/Controllers/Admin/ExportController.php:24
 * @route '/admin/ekspor'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

index.definition = {
    methods: ['get', 'head'],
    url: '/admin/ekspor',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\ExportController::index
 * @see app/Http/Controllers/Admin/ExportController.php:24
 * @route '/admin/ekspor'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\ExportController::index
 * @see app/Http/Controllers/Admin/ExportController.php:24
 * @route '/admin/ekspor'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});
/**
 * @see \App\Http\Controllers\Admin\ExportController::index
 * @see app/Http/Controllers/Admin/ExportController.php:24
 * @route '/admin/ekspor'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\ExportController::index
 * @see app/Http/Controllers/Admin/ExportController.php:24
 * @route '/admin/ekspor'
 */
const indexForm = (
    options?: RouteQueryOptions,
): RouteFormDefinition<'get'> => ({
    action: index.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\ExportController::index
 * @see app/Http/Controllers/Admin/ExportController.php:24
 * @route '/admin/ekspor'
 */
indexForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url(options),
    method: 'get',
});
/**
 * @see \App\Http\Controllers\Admin\ExportController::index
 * @see app/Http/Controllers/Admin/ExportController.php:24
 * @route '/admin/ekspor'
 */
indexForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url({
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        },
    }),
    method: 'get',
});

index.form = indexForm;
/**
 * @see \App\Http\Controllers\Admin\ExportController::downloadWord
 * @see app/Http/Controllers/Admin/ExportController.php:71
 * @route '/admin/ekspor-word'
 */
export const downloadWord = (
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: downloadWord.url(options),
    method: 'get',
});

downloadWord.definition = {
    methods: ['get', 'head'],
    url: '/admin/ekspor-word',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\ExportController::downloadWord
 * @see app/Http/Controllers/Admin/ExportController.php:71
 * @route '/admin/ekspor-word'
 */
downloadWord.url = (options?: RouteQueryOptions) => {
    return downloadWord.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\ExportController::downloadWord
 * @see app/Http/Controllers/Admin/ExportController.php:71
 * @route '/admin/ekspor-word'
 */
downloadWord.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: downloadWord.url(options),
    method: 'get',
});
/**
 * @see \App\Http\Controllers\Admin\ExportController::downloadWord
 * @see app/Http/Controllers/Admin/ExportController.php:71
 * @route '/admin/ekspor-word'
 */
downloadWord.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: downloadWord.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\ExportController::downloadWord
 * @see app/Http/Controllers/Admin/ExportController.php:71
 * @route '/admin/ekspor-word'
 */
const downloadWordForm = (
    options?: RouteQueryOptions,
): RouteFormDefinition<'get'> => ({
    action: downloadWord.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\ExportController::downloadWord
 * @see app/Http/Controllers/Admin/ExportController.php:71
 * @route '/admin/ekspor-word'
 */
downloadWordForm.get = (
    options?: RouteQueryOptions,
): RouteFormDefinition<'get'> => ({
    action: downloadWord.url(options),
    method: 'get',
});
/**
 * @see \App\Http\Controllers\Admin\ExportController::downloadWord
 * @see app/Http/Controllers/Admin/ExportController.php:71
 * @route '/admin/ekspor-word'
 */
downloadWordForm.head = (
    options?: RouteQueryOptions,
): RouteFormDefinition<'get'> => ({
    action: downloadWord.url({
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        },
    }),
    method: 'get',
});

downloadWord.form = downloadWordForm;
/**
 * @see \App\Http\Controllers\Admin\ExportController::download
 * @see app/Http/Controllers/Admin/ExportController.php:43
 * @route '/admin/ekspor/{jenis}'
 */
export const download = (
    args:
        | { jenis: string | number }
        | [jenis: string | number]
        | string
        | number,
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: download.url(args, options),
    method: 'get',
});

download.definition = {
    methods: ['get', 'head'],
    url: '/admin/ekspor/{jenis}',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\ExportController::download
 * @see app/Http/Controllers/Admin/ExportController.php:43
 * @route '/admin/ekspor/{jenis}'
 */
download.url = (
    args:
        | { jenis: string | number }
        | [jenis: string | number]
        | string
        | number,
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { jenis: args };
    }

    if (Array.isArray(args)) {
        args = {
            jenis: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        jenis: args.jenis,
    };

    return (
        download.definition.url
            .replace('{jenis}', parsedArgs.jenis.toString())
            .replace(/\/+$/, '') + queryParams(options)
    );
};

/**
 * @see \App\Http\Controllers\Admin\ExportController::download
 * @see app/Http/Controllers/Admin/ExportController.php:43
 * @route '/admin/ekspor/{jenis}'
 */
download.get = (
    args:
        | { jenis: string | number }
        | [jenis: string | number]
        | string
        | number,
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: download.url(args, options),
    method: 'get',
});
/**
 * @see \App\Http\Controllers\Admin\ExportController::download
 * @see app/Http/Controllers/Admin/ExportController.php:43
 * @route '/admin/ekspor/{jenis}'
 */
download.head = (
    args:
        | { jenis: string | number }
        | [jenis: string | number]
        | string
        | number,
    options?: RouteQueryOptions,
): RouteDefinition<'head'> => ({
    url: download.url(args, options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\ExportController::download
 * @see app/Http/Controllers/Admin/ExportController.php:43
 * @route '/admin/ekspor/{jenis}'
 */
const downloadForm = (
    args:
        | { jenis: string | number }
        | [jenis: string | number]
        | string
        | number,
    options?: RouteQueryOptions,
): RouteFormDefinition<'get'> => ({
    action: download.url(args, options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\ExportController::download
 * @see app/Http/Controllers/Admin/ExportController.php:43
 * @route '/admin/ekspor/{jenis}'
 */
downloadForm.get = (
    args:
        | { jenis: string | number }
        | [jenis: string | number]
        | string
        | number,
    options?: RouteQueryOptions,
): RouteFormDefinition<'get'> => ({
    action: download.url(args, options),
    method: 'get',
});
/**
 * @see \App\Http\Controllers\Admin\ExportController::download
 * @see app/Http/Controllers/Admin/ExportController.php:43
 * @route '/admin/ekspor/{jenis}'
 */
downloadForm.head = (
    args:
        | { jenis: string | number }
        | [jenis: string | number]
        | string
        | number,
    options?: RouteQueryOptions,
): RouteFormDefinition<'get'> => ({
    action: download.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        },
    }),
    method: 'get',
});

download.form = downloadForm;
const ExportController = { index, downloadWord, download };

export default ExportController;
