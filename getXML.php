<?php
libxml_use_internal_errors(true);
$url = 'https://perpus.setneg.go.id/index.php?resultXML=true&search=Search&keywords=title=hukum';
//$xml = new SimpleXMLElement($url, LIBXML_NSCLEAN, true);
//echo "<pre>";var_dump($xml);
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
$myXMLData = curl_exec($ch);
//echo "<pre>";var_dump($myXMLData);exit();
$xml = simplexml_load_string($myXMLData);
if ($xml === false) {
    echo "Failed loading XML: ";
    foreach(libxml_get_errors() as $error) {
        echo "<br>", $error->message;
    }
} else {
    echo "<pre>";print_r($xml);
}
curl_close($ch);
?>