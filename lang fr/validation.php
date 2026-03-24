<?php

return [
    'accepted'             => 'Le champ :attribute doit être accepté.',
    'active_url'           => 'Le champ :attribute n\'est pas une URL valide.',
    'after'                => 'Le champ :attribute doit être une date après :date.',
    'alpha'                => 'Le champ :attribute ne peut contenir que des lettres.',
    'alpha_num'            => 'Le champ :attribute ne peut contenir que des lettres et des chiffres.',
    'confirmed'            => 'La confirmation du champ :attribute ne correspond pas.',
    'date'                 => 'Le champ :attribute n\'est pas une date valide.',
    'email'                => 'Le champ :attribute doit être une adresse email valide.',
    'exists'               => 'Le champ :attribute sélectionné est invalide.',
    'file'                 => 'Le champ :attribute doit être un fichier.',
    'image'                => 'Le champ :attribute doit être une image.',
    'in'                   => 'Le champ :attribute est invalide.',
    'max'                  => [
        'numeric' => 'La valeur du champ :attribute ne peut être supérieure à :max.',
        'file'    => 'Le fichier :attribute ne peut pas dépasser :max kilo-octets.',
        'string'  => 'Le champ :attribute ne peut pas dépasser :max caractères.',
        'array'   => 'Le champ :attribute ne peut pas avoir plus de :max éléments.',
    ],
    'mimes'                => 'Le champ :attribute doit être un fichier de type : :values.',
    'min'                  => [
        'numeric' => 'La valeur du champ :attribute doit être supérieure à :min.',
        'file'    => 'Le fichier :attribute doit avoir au moins :min kilo-octets.',
        'string'  => 'Le champ :attribute doit avoir au moins :min caractères.',
        'array'   => 'Le champ :attribute doit avoir au moins :min éléments.',
    ],
    'not_in'               => 'Le champ :attribute sélectionné n\'est pas valide.',
    'numeric'              => 'Le champ :attribute doit être un nombre.',
    'required'             => 'Le champ :attribute est obligatoire.',
    'string'               => 'Le champ :attribute doit être une chaîne de caractères.',
    'unique'               => 'La valeur du champ :attribute est déjà utilisée.',
    'url'                  => 'Le format du champ :attribute est invalide.',
    'nullable'             => 'Le champ :attribute peut être nul.',

    // ✅ CE MESSAGE — quand le fichier dépasse la limite PHP
    'uploaded' => '⚠️ Le fichier est trop volumineux. Réduisez la taille (limite PHP : 8 Mo). Modifiez php.ini pour augmenter cette limite.',

    'attributes' => [
        'titre'        => 'titre',
        'contenu'      => 'contenu',
        'categorie_id' => 'catégorie',
        'image'        => 'image',
        'video'        => 'vidéo',
        'statut'       => 'statut',
        'name'         => 'nom',
        'email'        => 'adresse e-mail',
        'password'     => 'mot de passe',
        'contenu'      => 'commentaire',
    ],
];
