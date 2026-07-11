<?php
namespace App\Response;

use SimpleXMLElement;

class XmlResponse implements Response
{
    public function view(?int $httpCode = 200, ?array $data): void
    {
        // remove any string that could create an invalid JSON 
        // such as PHP Notice, Warning, logs...
        ob_start();
        ob_clean();

        // this will clean up any previously added headers, to start clean
        header_remove();

        header('Content-type: application/xml');
        http_response_code($httpCode);
        echo $this->array_to_xml($data, new SimpleXMLElement('<data/>'))->asXML();
        exit();
    }


    private function array_to_xml(array $data, SimpleXMLElement $xml)
    {
        foreach ($data as $name => $value) {
            is_array($value)
                ? $this->array_to_xml($value, $xml->addChild($name))
                : $xml->addChild($name, $value);
        }

        return $xml;
    }
}