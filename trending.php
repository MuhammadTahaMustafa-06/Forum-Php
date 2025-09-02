<?php
// Include the database connection
include 'db_connect.php';
// Query to fetch hashtags and their count based on mentions in the topic_hashtags table
$query = "
SELECT h.id, h.name, COUNT(DISTINCT th.topic_id) AS count 
FROM hashtags h
LEFT JOIN topic_hashtags th ON h.id = th.hashtag_id
GROUP BY h.name
ORDER BY count DESC
LIMIT 10";

$hashtags = $conn->query($query);

if (!$hashtags) {
    die("Error fetching hashtags: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trending Hashtags</title>
    <!-- Include Bootstrap and FontAwesome for modern UI -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">

    <style>
        /* Global styles for the page */
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f8f9fa;
            padding: 3rem;
        }

        .card {
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .card-body {
            padding: 1.5rem;
        }

        .hashtag-icon {
            font-size: 2rem;
            color: #007bff;
        }

        .card-title {
            font-size: 1.5rem;
        }

        .card-subtitle {
            font-size: 1rem;
            color: #6c757d;
        }
    </style>
</head>

<body>

    <div class="container-fluid">
        <h2 class="text-center mb-4">Trending Hashtags</h2>
        <div class="row">
            <?php while ($row = $hashtags->fetch_assoc()): ?>
                <div class="col-md-4">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="hashtag-icon"><i class="fa fa-hashtag"></i></span>
                                <div>
                                    <!-- Create a link for each hashtag that passes the hashtag id -->
                                    <a href="topics.php?hashtag_id=<?php echo $row['id']; ?>" class="card-title">
                                        <b><?php echo htmlspecialchars($row['name']); ?></b>
                                    </a>

                                    <h6 class="card-subtitle mb-2 text-muted">
                                        <?php echo $row['count']; ?> mentions
                                    </h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>

</body>

</html>
