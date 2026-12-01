<?php
class OmdbService
{
    private string $apiKey;
    public function __construct()
    {
        $this->apiKey = "5224b121";
    }
    public function search(string $title): array
    {

        $url = "http://www.omdbapi.com/?apikey=" . $this->apiKey . "&type=movie&s=" . urlencode($title);
        // file_get... fait la requete avec l'url
        $json = file_get_contents($url);

        if ($json === false) {
            return [];
        }

        // pour décoder le json
        $data = json_decode($json, true);


        if (!is_array($data) || ($data["Response"] ?? 'False') === 'False') {

            return [];
        }

        // on récupere la donnée
        return $data['Search'];
    }
}
