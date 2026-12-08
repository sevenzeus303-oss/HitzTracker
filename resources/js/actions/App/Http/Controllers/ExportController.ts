import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\ExportController::__invoke
* @see app/Http/Controllers/ExportController.php:12
* @route '/rekap/export'
*/
const ExportController = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: ExportController.url(options),
    method: 'get',
})

ExportController.definition = {
    methods: ["get","head"],
    url: '/rekap/export',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\ExportController::__invoke
* @see app/Http/Controllers/ExportController.php:12
* @route '/rekap/export'
*/
ExportController.url = (options?: RouteQueryOptions) => {
    return ExportController.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\ExportController::__invoke
* @see app/Http/Controllers/ExportController.php:12
* @route '/rekap/export'
*/
ExportController.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: ExportController.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\ExportController::__invoke
* @see app/Http/Controllers/ExportController.php:12
* @route '/rekap/export'
*/
ExportController.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: ExportController.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\ExportController::__invoke
* @see app/Http/Controllers/ExportController.php:12
* @route '/rekap/export'
*/
const ExportControllerForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: ExportController.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\ExportController::__invoke
* @see app/Http/Controllers/ExportController.php:12
* @route '/rekap/export'
*/
ExportControllerForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: ExportController.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\ExportController::__invoke
* @see app/Http/Controllers/ExportController.php:12
* @route '/rekap/export'
*/
ExportControllerForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: ExportController.url({
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'get',
})

ExportController.form = ExportControllerForm

export default ExportController