import {
    queryParams,
    type RouteQueryOptions,
    type RouteDefinition,
    type RouteFormDefinition,
} from './../../../wayfinder';
import settings from './settings';
import items from './items';
/**
 * @see \App\Http\Controllers\Admin\GameController::index
 * @see app/Http/Controllers/Admin/GameController.php:32
 * @route '/admin/game'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

index.definition = {
    methods: ['get', 'head'],
    url: '/admin/game',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\GameController::index
 * @see app/Http/Controllers/Admin/GameController.php:32
 * @route '/admin/game'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\GameController::index
 * @see app/Http/Controllers/Admin/GameController.php:32
 * @route '/admin/game'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});
/**
 * @see \App\Http\Controllers\Admin\GameController::index
 * @see app/Http/Controllers/Admin/GameController.php:32
 * @route '/admin/game'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\GameController::index
 * @see app/Http/Controllers/Admin/GameController.php:32
 * @route '/admin/game'
 */
const indexForm = (
    options?: RouteQueryOptions,
): RouteFormDefinition<'get'> => ({
    action: index.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\GameController::index
 * @see app/Http/Controllers/Admin/GameController.php:32
 * @route '/admin/game'
 */
indexForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url(options),
    method: 'get',
});
/**
 * @see \App\Http\Controllers\Admin\GameController::index
 * @see app/Http/Controllers/Admin/GameController.php:32
 * @route '/admin/game'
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
const game = {
    index: Object.assign(index, index),
    settings: Object.assign(settings, settings),
    items: Object.assign(items, items),
};

export default game;
