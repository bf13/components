<?php
namespace BF13\Component\Profiler;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Bundle\FrameworkBundle\DataCollector\AbstractDataCollector;

class Bf13ProfilerCollector extends AbstractDataCollector
{
    protected $release;

    public function __construct(protected Bf13ProfilerDataCollector $dataSource, protected string $release_file)
    {
        $this->release = \file_get_contents($release_file);
    }

    public function collect(Request $request, Response $response, \Throwable $exception = null): void
    {
        $this->data = array_merge(['release' => $this->release], $this->dataSource->getData());
    }

    public function getDatagrids()
    {
        return $this->data['datagrids'];
    }

    public function getForms()
    {
        return $this->data['forms'];
    }

    public function getDQL()
    {
        return $this->data['dql'];
    }

    protected function getDottedData($data, $stack = [], $prefix = '')
    {
        $stack = [];

        foreach($data as $key => $value)
        {
            if( is_array($value))
            {
                $stacked = $this->getDottedData($value, $stack, $prefix . '.' . $key);

                $stack = array_merge($stack, $stacked);

            } else {

                $index = $this->stringShorter(sprintf('%s.%s', $prefix, $key));

                $stack[$index] = $value;
            }
        }

        return $stack;
    }

    protected function stringShorter($string, $len_start = 10, $len_end = 60, $replace = '...') : string
    {
        if (strlen($string) > $len_end + $len_start + 3 + 10)
        {
            return sprintf('%s...%s', substr($string, 0, $len_start), substr($string, - $len_end));
        }

        return $string;

    }

    public static function getTemplate(): ?string
    {
        return '_common/profiler/template.html.twig';
    }

    /**
     * Get the value of release
     */
    public function getRelease()
    {
        return $this->data['release'];
    }
}
