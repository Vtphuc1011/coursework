<?php
function totalReviews($pdo)
{
    $query = query($pdo, 'SELECT COUNT(*) FROM review');
    $row = $query->fetch();
    return $row[0];
}

function query($pdo, $sql, $parameters = [])
{
    $query = $pdo->prepare($sql);
    $query->execute($parameters);
    return $query;
}

function getReview($pdo, $id)
{
    $parameters = [':id' => $id];
    $query = query($pdo, 'SELECT * FROM review WHERE id = :id', $parameters);
    return $query->fetch();
}

function updateReview($pdo, $id, $reviewtext)
{
    $query = 'UPDATE review SET reviewtext = :reviewtext, reviewdate = CURDATE() WHERE id = :id';
    $parameters = [':reviewtext' => $reviewtext, ':id' => $id];
    query($pdo, $query, $parameters);
}

function deleteReview($pdo, $id)
{
    $parameters = [':id' => $id];
    query($pdo, 'DELETE FROM review WHERE id = :id', $parameters);
}

function addReview($pdo, $reviewtext, $userid, $filmid)
{
    $query = 'INSERT INTO review (reviewtext, reviewdate, userid, filmid) 
    VALUES (:reviewtext, CURDATE(), :userid, :filmid)';
    $parameters = [':reviewtext' => $reviewtext, ':userid' => $userid, ':filmid' => $filmid];
    query($pdo, $query, $parameters);
}

function allUsers($pdo)
{
    $users = query($pdo, 'SELECT * FROM user');
    return $users->fetchAll();
}

function allFilms($pdo)
{
    $films = query($pdo, 'SELECT * FROM film');
    return $films->fetchAll();
}

function allReviews($pdo)
{
    $sql = 'SELECT review.id, reviewtext, reviewdate, name, email, filmName, image 
            FROM review
            INNER JOIN user ON userid = user.id 
            INNER JOIN film ON filmid = film.id';

    $reviews = query($pdo, $sql);
    return $reviews->fetchAll();
}

function deleteUser($pdo, $id)
{
    query($pdo, 'DELETE FROM user WHERE id = :id', ['id' => $id]);
}

function addUser($pdo, $name, $email)
{
    query($pdo, 'INSERT INTO user (name, email) VALUES (:name, :email)', [
        'name' => $name,
        'email' => $email
    ]);
}

function updateUser($pdo, $id, $name, $email)
{
    query($pdo, 'UPDATE user SET name = :name, email = :email WHERE id = :id', [
        'id' => $id,
        'name' => $name,
        'email' => $email
    ]);
}

function getUser($pdo, $id)
{
    return query($pdo, 'SELECT * FROM user WHERE id = :id', ['id' => $id])->fetch();
}

function deleteFilm($pdo, $id)
{
    query($pdo, 'DELETE FROM film WHERE id = :id', ['id' => $id]);
}

function addFilm($pdo, $filmName, $year, $image)
{
    $query = 'INSERT INTO film (filmName, year, image) VALUES (:filmName, :year, :image)';
    $parameters = [
        ':filmName' => $filmName,
        ':year' => $year,
        ':image' => $image
    ];

    query($pdo, $query, $parameters);
}

function updateFilm($pdo, $id, $filmName, $year, $image)
{
    $query = 'UPDATE film SET filmName = :filmName, year = :year, image = :image WHERE id = :id';
    $parameters = [':id' => $id, ':filmName' => $filmName, ':year' => $year, ':image' => $image];
    query($pdo, $query, $parameters);
}

function getFilm($pdo, $id)
{
    return query($pdo, 'SELECT * FROM film WHERE id = :id', ['id' => $id])->fetch();
}

function addContact($pdo, $name, $email, $message)
{
    $query = 'INSERT INTO contact (name, email, message) VALUES (:name, :email, :message)';
    $parameters = [':name' => $name, ':email' => $email, ':message' => $message];
    query($pdo, $query, $parameters);
}

function allContacts($pdo)
{
    return query($pdo, 'SELECT * FROM contact ORDER BY contact_date DESC')->fetchAll();
}

function deleteContact($pdo, $id)
{
    $parameters = [':id' => $id];
    query($pdo, 'DELETE FROM contact WHERE id = :id', $parameters);
}

function searchReviews($pdo, $searchTerm) {
$query = 'SELECT review.id, reviewtext, reviewdate, name, email, filmName, image 
              FROM review
              INNER JOIN user ON userid = user.id 
              INNER JOIN film ON filmid = film.id
              WHERE filmName LIKE CONCAT("%", :searchTerm, "%")
              ORDER BY reviewdate DESC';
    
    // Add % wildcards before and after the term for partial matching
    $parameters = [':searchTerm' => $searchTerm];
    
    $reviews = query($pdo, $query, $parameters);
    return $reviews->fetchAll();
}

function getRandomReview($pdo) {
    $query = 'SELECT review.id, reviewtext, reviewdate, name, email, filmName, image 
              FROM review
              INNER JOIN user ON userid = user.id 
              INNER JOIN film ON filmid = film.id
              ORDER BY RAND() 
              LIMIT 1';
    
    $result = query($pdo, $query);
    return $result->fetch(); // Use fetch() instead of fetchAll() because we only want ONE row
}