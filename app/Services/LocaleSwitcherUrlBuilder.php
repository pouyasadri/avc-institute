<?php

namespace App\Services;

use App\Services\Blog\BlogSlugResolver;
use Illuminate\Http\Request;
use Throwable;

class LocaleSwitcherUrlBuilder
{
    public function __construct(
        protected BlogSlugResolver $slugResolver,
        protected Request $request,
    ) {}

    public function urlForLocale(string $targetLocale): string
    {
        $currentRoute = $this->request->route();

        if (! $currentRoute || ! $currentRoute->getName()) {
            return url($targetLocale);
        }

        $routeName = $currentRoute->getName();

        if ($routeName === 'blog.show') {
            return $this->blogShowUrl($targetLocale, $currentRoute->parameter('blog'));
        }

        try {
            $params = $currentRoute->parameters();
            $paramNames = method_exists($currentRoute, 'parameterNames')
                ? $currentRoute->parameterNames()
                : [];

            if (! empty($paramNames)) {
                $params = array_intersect_key($params, array_flip($paramNames));
            }

            $params['locale'] = $targetLocale;

            return route($routeName, $params);
        } catch (Throwable $e) {
            $segments = $this->request->segments();
            $currentPath = count($segments) > 1 ? implode('/', array_slice($segments, 1)) : '';

            return url($targetLocale.($currentPath ? '/'.$currentPath : ''));
        }
    }

    private function blogShowUrl(string $targetLocale, mixed $rawSlug): string
    {
        if (! is_string($rawSlug) || $rawSlug === '') {
            return route('blog.index', ['locale' => $targetLocale]);
        }

        $translation = $this->slugResolver->resolve(app()->getLocale(), $rawSlug);
        $post = $translation?->post;

        if (! $post) {
            return route('blog.index', ['locale' => $targetLocale]);
        }

        $post->loadMissing('translations');
        $altTranslation = $post->getTranslation($targetLocale, false);

        if ($altTranslation && $altTranslation->slug) {
            return route('blog.show', [
                'locale' => $targetLocale,
                'blog' => $altTranslation->slug,
            ]);
        }

        return route('blog.index', ['locale' => $targetLocale]);
    }
}
