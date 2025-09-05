<?php
namespace Webdock;
use Psr\Http\Message\ResponseInterface;
use ArrayAccess;
use Iterator;

class WebdockHeaderObject implements ArrayAccess, Iterator
{
    protected $headers = [];
    private $position = 0;
    public function __construct(ResponseInterface $response)
    {
        $params = $response->getHeaders();
        $this->headers = $params;
    }

    public function __get($name)
    {
        return isset($this->headers[$name]) ? $this->headers[$name] : null;
    }

    public function toArray()
    {
        return $this->headers;
    }
    public function current(): mixed
    {
        return $this->headers[$this->position];
    }

    public function rewind(): void
    {
        $this->position = 0;
    }

    public function key(): mixed
    {
        return $this->position;
    }

    public function next(): void
    {
        ++$this->position;
    }

    public function valid(): bool
    {
        return isset($this->headers[$this->position]);
    }
    public function offsetSet($offset, $value): void
    {
        if (is_null($offset)) {
            $this->headers[] = $value;
        } else {
            $this->headers[$offset] = $value;
        }
    }

    public function offsetExists($offset): bool
    {
        return isset($this->headers[$offset]);
    }

    public function offsetUnset($offset): void
    {
        unset($this->headers[$offset]);
    }

    public function offsetGet($offset): mixed
    {
        return isset($this->headers[$offset]) ? $this->headers[$offset] : null;
    }
}
