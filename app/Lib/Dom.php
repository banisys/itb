<?php

namespace App\Lib;

use DOMDocument;
use DOMElement;
use DOMNodeList;
use Illuminate\Support\Collection;
use phpQuery;

/**
 * Class Dom
 * @package App\Lib
 *
 * public:
 *      find
 *
 * private:
 *      findInCollection
 *      findInDOMNodeList
 *
 */

class Dom extends DOMDocument
{

    protected string $html = '';

    public function __construct($version = '', $encoding = '')
    {
        parent::__construct($version, $encoding);
    }

    /**
     * @param string $source
     * @param int $options
     * @return bool
     */
    public function loadHTML($source, $options = 0, $force_load = false): bool
    {

        $result = @parent::loadHTML($source, $options);
        $this->html = $source;

        return $result;
    }

    /**
     * @param $selector
     * @return Collection|null
     * @deprecated
     *
     */
    public function find($selector): ?Collection
    {
        $selector = trim($selector);


        // Parses attributes
        $segments = explode('[', $selector);
        //todo


        // Parses id, class, tag, index
        $segments = explode(' ', $selector);


        $result = null;
        foreach ($segments as $i => $segment) {
            switch ($this->getSegmentType($segment)) {
                case 'id':
                    $segment = trim($segment, '#');
                    $result = $this->findByProperty($segment, $result, null, 'id');
                    break;
                case 'class':
                    $segment = trim($segment, '.');
                    $result = $this->findByProperty($segment, $result, null, 'class');
                    break;
                case 'tag':
                    $result = $this->findByProperty($segment, $result, null, 'tag');
                    break;
                case 'index':
                    $result = $this->findByProperty($segment, $result, null, 'index');
                    break;
            }
        }


        return $result;
    }

    /**
     * @param $name
     * @param null $source
     * @param Collection|null $collect
     * @param string $type
     * @return Collection
     */
    private function findByProperty($name, $source = null, Collection $collect = null, $type = 'tag'): Collection
    {
        //dd($type);
        $result = new Collection();

        if ($source) {
            if ($type == 'index') {
                if ($source->count() > (integer) $name)
                    return $source[$name];
                else
                    return $result;
            }


            foreach ($source as $i => $item) {
                if ($item->nodeType == XML_ELEMENT_NODE) {
                    switch ($type) {
                        case 'tag':
                            if ($item->tagName == $name) {
                                $result->push($item);
                            }
                            break;
                        case 'id':
                        case 'class':
                            if ($item->hasAttribute($type)) {
                                $atts = explode(' ', $item->getAttribute($type));
                                if (in_array($name, $atts)) {
                                    $result->push($item);
                                }
                            }
                            break;
                    }

                    if ($item->hasChildNodes()) {
                        $result = $this->findByProperty($name, $item->childNodes, $result, $type);
                    }
                }
            }
        }
        else {
            switch ($type) {
                case 'tag':
                    $items = $this->getElementsByTagName($name);
                    foreach ($items as $i => $item) {
                        $result->push($item);
                    }
                    break;
                case 'id':
                case 'class':
                    $source = $this->getElementsByTagName('html')[0];
                    //dd($source->childNodes);
                    $result = $this->findByProperty($name, $source->childNodes, null, $type);
                    break;
            }
        }

        if ($collect)
            $result = $collect->merge($result);

        return $result;
    }

    /**
     * @param $segment
     * @return string
     */
    private function getSegmentType($segment): string
    {
        $type = substr($segment, 0, 1);

        if ($type == '.')
            return 'class';
        else if ($type == '#')
            return 'id';
        else if (is_numeric($type))
            return 'index';
        else
            return 'tag';
    }

}
