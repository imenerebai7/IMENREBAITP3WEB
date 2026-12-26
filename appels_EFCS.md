## Consulter un film en particulier

```graphql
query { film(id: 1) { title critics { id score comment } } }
```

## Consultation de tous les acteurs d’un certain film

```graphql
query { film(id: 1) { title actors { last_name first_name birthdate } } }
```

## Recherche de films - Cas 1 : Sans critère avec pagination (demandez la page 1)

```graphql
query { films(page: 1) { data { id title description release_year length } paginatorInfo { currentPage lastPage total } } }
```

## Recherche de films - Cas 2 : Avec le mot-clé "AL" (sur titre ou descritpion) avec pagination (demandez la page 1)

```graphql
query { films(keyword: "AL", page: 1) { data { id title description release_year length } paginatorInfo { currentPage lastPage total } } }
```

## Recherche de films - Cas 3 : Avec le mot-clé "AL" (sur titre ou descritpion), minimum année 2006, entre 120 et 150 minutes avec pagination (demandez la page 1)

```graphql
query { films(keyword: "AL", min_year: 2006, length: {min: 120, max: 150}, page: 1) { data { id title description release_year length } paginatorInfo { currentPage lastPage total } } }
```

## Consulter les informations de l’utilisateur authentifié

```graphql
query { me { id email first_name last_name } }
```

## Consulter les critiques de l’utilisateur authentifié

```graphql
query { myCritics { id score comment } }
```

## Ajout d’une critique de film

```graphql
mutation { createCritic(input: {film_id: 1, score: 90, comment: "Excellent"}) { average_score votes film { id title } } }
```

## Ajout d’un acteur (lier l'acteur au film 1, mettre à jour l'image du film 2)

```graphql
mutation { createActor(input: {last_name: "Tremblay", first_name: "Julie", birthdate: "1990-05-12", films: {connect: [1], update: [{id: 2, image: "nouvelle.jpg"}]}}) { last_name first_name birthdate films { id title } } }
```

