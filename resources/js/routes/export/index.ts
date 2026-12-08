import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../wayfinder'
/**
* @see \App\Http\Controllers\ExportController::__invoke
* @see app/Http/Controllers/ExportController.php:12
* @route '/rekap/export'
*/
export const works = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: works.url(options),
    method: 'get',
})

works.definition = {
    methods: ["get","head"],
    url: '/rekap/export',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\ExportController::__invoke
* @see app/Http/Controllers/ExportController.php:12
* @route '/rekap/export'
*/
works.url = (options?: RouteQueryOptions) => {
    return works.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\ExportController::__invoke
* @see app/Http/Controllers/ExportController.php:12
* @route '/rekap/export'
*/
works.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: works.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\ExportController::__invoke
* @see app/Http/Controllers/ExportController.php:12
* @route '/rekap/export'
*/
works.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: works.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\ExportController::__invoke
* @see app/Http/Controllers/ExportController.php:12
* @route '/rekap/export'
*/
const worksForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: works.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\ExportController::__invoke
* @see app/Http/Controllers/ExportController.php:12
* @route '/rekap/export'
*/
worksForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: works.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\ExportController::__invoke
* @see app/Http/Controllers/ExportController.php:12
* @route '/rekap/export'
*/
worksForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: works.url({
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'get',
})

works.form = worksForm

const exportMethod = {
    works: Object.assign(works, works),
}

export default exportMethod