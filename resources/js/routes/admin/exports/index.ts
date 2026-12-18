import {
    queryParams,
    type RouteQueryOptions,
    type RouteDefinition,
    type RouteFormDefinition,
    applyUrlDefaults,
} from './../../../wayfinder';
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
 * @see \App\Http\Controllers\Admin\ExportController::word
 * @see app/Http/Controllers/Admin/ExportController.php:71
 * @route '/admin/ekspor-word'
 */
export const word = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: word.url(options),
    method: 'get',
});

word.definition = {
    methods: ['get', 'head'],
    url: '/admin/ekspor-word',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\ExportController::word
 * @see app/Http/Controllers/Admin/ExportController.php:71
 * @route '/admin/ekspor-word'
 */
word.url = (options?: RouteQueryOptions) => {
    return word.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\ExportController::word
 * @see app/Http/Controllers/Admin/ExportController.php:71
 * @route '/admin/ekspor-word'
 */
word.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: word.url(options),
    method: 'get',
});
/**
 * @see \App\Http\Controllers\Admin\ExportController::word
 * @see app/Http/Controllers/Admin/ExportController.php:71
 * @route '/admin/ekspor-word'
 */
word.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: word.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\ExportController::word
 * @see app/Http/Controllers/Admin/ExportController.php:71
 * @route '/admin/ekspor-word'
 */
const wordForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: word.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\ExportController::word
 * @see app/Http/Controllers/Admin/ExportController.php:71
 * @route '/admin/ekspor-word'
 */
wordForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: word.url(options),
    method: 'get',
});
/**
 * @see \App\Http\Controllers\Admin\ExportController::word
 * @see app/Http/Controllers/Admin/ExportController.php:71
 * @route '/admin/ekspor-word'
 */
wordForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: word.url({
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        },
    }),
    method: 'get',
});

word.form = wordForm;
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
const exports = {
    index: Object.assign(index, index),
    word: Object.assign(word, word),
    download: Object.assign(download, download),
};

export default exports;
