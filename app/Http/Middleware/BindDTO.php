<?php
declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Message\ResponseInterface;
use ReflectionParameter;
use App\Support\ApiResponse;

/**
 *
 */
class BindDTO
{
    /**
     * @param ServerRequestInterface $request
     * @param Closure $next
     * @return mixed|ResponseInterface|ServerRequestInterface
     * @throws \ReflectionException
     */
    public function handle(ServerRequestInterface $request, Closure $next)
    {
        $route = $request->route();
        if (!$route) {
            return $next($request);
        }

        $action = $route->getAction()['controller'] ?? null;
        if (
            $action
            && str_contains($action, '@')
        ) {
            [$controllerClass, $method] = explode('@', $action);
            $reflection = new \ReflectionClass($controllerClass);

            if ($reflection->hasMethod($method)) {
                foreach ($reflection->getMethod($method)->getParameters() as $param) {
                    $dto = $this->tryBindDTO($request, $param);
                    if ($dto instanceof $request) {
                        return $dto;
                    }
                }
            }
        }

        return $next($request);
    }

    /**
     * @param ServerRequestInterface $request
     * @param ReflectionParameter $param
     * @return ResponseInterface|null
     */
    private function tryBindDTO(
        ServerRequestInterface $request, ReflectionParameter $param
    ): ?ResponseInterface
    {
        $type = $param->getType();
        if (
            !$type
            || $type->isBuiltin()
        ) {
            return null;
        }

        $dtoClass = $type->getName();
        if (!class_exists($dtoClass)) {
            return null;
        }

        $data = array_merge($request->route()->parameters(), $request->all());

        try {
            $dto = new $dtoClass(...$data);
        } catch (\Throwable $e) {
            return ApiResponse::error('Некорректный пейлоад для DTO ' . $dtoClass, 422, $e->getMessage());
        }

        app()->instance($dtoClass, $dto);

        return null;
    }
}
