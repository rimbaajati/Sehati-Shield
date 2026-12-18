import {
    queryParams,
    type RouteQueryOptions,
    type RouteDefinition,
    type RouteFormDefinition,
    applyUrlDefaults,
} from './../../../wayfinder';
/**
 * @see \App\Http\Controllers\Guru\ExportController::download
 * @see app/Http/Controllers/Guru/ExportController.php:25
 * @route '/guru/ekspor/{jenis}'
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
    url: '/guru/ekspor/{jenis}',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Guru\ExportController::download
 * @see app/Http/Controllers/Guru/ExportController.php:25
 * @route '/guru/ekspor/{jenis}'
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
 * @see \App\Http\Controllers\Guru\ExportController::download
 * @see app/Http/Controllers/Guru/ExportController.php:25
 * @route '/guru/ekspor/{jenis}'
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
 * @see \App\Http\Controllers\Guru\ExportController::download
 * @see app/Http/Controllers/Guru/ExportController.php:25
 * @route '/guru/ekspor/{jenis}'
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
 * @see \App\Http\Controllers\Guru\ExportController::download
 * @see app/Http/Controllers/Guru/ExportController.php:25
 * @route '/guru/ekspor/{jenis}'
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
 * @see \App\Http\Controllers\Guru\ExportController::download
 * @see app/Http/Controllers/Guru/ExportController.php:25
 * @route '/guru/ekspor/{jenis}'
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
 * @see \App\Http\Controllers\Guru\ExportController::download
 * @see app/Http/Controllers/Guru/ExportController.php:25
 * @route '/guru/ekspor/{jenis}'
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
    download: Object.assign(download, download),
};

export default exports;
