import {
    queryParams,
    type RouteQueryOptions,
    type RouteDefinition,
    type RouteFormDefinition,
} from './../../../../wayfinder';
/**
 * @see \App\Http\Controllers\Admin\GameController::update
 * @see app/Http/Controllers/Admin/GameController.php:172
 * @route '/admin/game/pengaturan'
 */
export const update = (
    options?: RouteQueryOptions,
): RouteDefinition<'put'> => ({
    url: update.url(options),
    method: 'put',
});

update.definition = {
    methods: ['put'],
    url: '/admin/game/pengaturan',
} satisfies RouteDefinition<['put']>;

/**
 * @see \App\Http\Controllers\Admin\GameController::update
 * @see app/Http/Controllers/Admin/GameController.php:172
 * @route '/admin/game/pengaturan'
 */
update.url = (options?: RouteQueryOptions) => {
    return update.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\GameController::update
 * @see app/Http/Controllers/Admin/GameController.php:172
 * @route '/admin/game/pengaturan'
 */
update.put = (options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(options),
    method: 'put',
});

/**
 * @see \App\Http\Controllers\Admin\GameController::update
 * @see app/Http/Controllers/Admin/GameController.php:172
 * @route '/admin/game/pengaturan'
 */
const updateForm = (
    options?: RouteQueryOptions,
): RouteFormDefinition<'post'> => ({
    action: update.url({
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PUT',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        },
    }),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\GameController::update
 * @see app/Http/Controllers/Admin/GameController.php:172
 * @route '/admin/game/pengaturan'
 */
updateForm.put = (
    options?: RouteQueryOptions,
): RouteFormDefinition<'post'> => ({
    action: update.url({
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PUT',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        },
    }),
    method: 'post',
});

update.form = updateForm;
const settings = {
    update: Object.assign(update, update),
};

export default settings;
