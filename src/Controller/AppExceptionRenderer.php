<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Error\ExceptionRendererInterface;
use Cake\Http\Exception\MissingControllerException;
use Cake\Http\Response;
use Cake\Http\ServerRequest;
use Psr\Http\Message\ResponseInterface;

class AppExceptionRenderer implements ExceptionRendererInterface
{
    protected $exception;
    protected $request;

    public function __construct($exception, ServerRequest $request)
    {
        $this->exception = $exception;
        $this->request = $request;
    }

    public function render(): ResponseInterface
    {
        if ($this->exception instanceof MissingControllerException) {
            $response = new Response();
            $response = $response->withStatus(404);
            $body = $this->render404Page();

            $response->getBody()->write($body);

            return $response;
        }

        // Fallback to default error rendering
        $response = new Response();
        $response = $response->withStatus(500);
        $body = $this->render500Page();
        $response->getBody()->write($body);

        return $response;
    }

    protected function render404Page(): string
    {
        ob_start();
        include dirname(__DIR__, 2) . '/templates/Error/404.php';

        return ob_get_clean();
    }
        protected function render500Page(): string
    {
        ob_start();
        include dirname(__DIR__, 2) . '/templates/Error/500.php';

        return ob_get_clean();
    }

    public function write(string|ResponseInterface $output): void
    {
        // TODO: Implement write() method.
    }
}
