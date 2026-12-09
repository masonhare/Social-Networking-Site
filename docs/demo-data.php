<?php

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

if (($argv[1] ?? '') !== '--local-demo') {
    fwrite(STDERR, "Usage: php docs/demo-data.php --local-demo\n");
    exit(1);
}

require __DIR__ . '/../db_connect.php';

if (!in_array($host, ['localhost', '127.0.0.1', '::1'], true)) {
    fwrite(STDERR, "The demo loader requires a local database.\n");
    exit(1);
}

$accounts = [
    ['demo_maya', 'Maya', 'Chen', 'maya@example.test', '202-555-0101'],
    ['demo_jordan', 'Jordan', 'Reed', 'jordan@example.test', '202-555-0102'],
    ['demo_nina', 'Nina', 'Patel', 'nina@example.test', '202-555-0103'],
    ['demo_leo', 'Leo', 'Martinez', 'leo@example.test', '202-555-0104'],
    ['demo_avery', 'Avery', 'Brooks', 'avery@example.test', '202-555-0105'],
    ['demo_riley', 'Riley', 'Morgan', 'riley@example.test', '202-555-0106'],
    ['demo_sam', 'Sam', 'Rivera', 'sam@example.test', '202-555-0107'],
    ['demo_alex', 'Alex', 'Park', 'alex@example.test', '202-555-0108'],
    ['demo_iman', 'Iman', 'Haddad', 'iman@example.test', '202-555-0109'],
    ['demo_taylor', 'Taylor', 'Nguyen', 'taylor@example.test', '202-555-0110'],
    ['demo_quinn', 'Quinn', 'Davis', 'quinn@example.test', '202-555-0111'],
    ['demo_casey', 'Casey', 'Bell', 'casey@example.test', '202-555-0112'],
];

$posts = [
    'study' => ['demo_maya', 'Library study group',
        'Our database study group meets in the library at 4. Bring a query you want to work through.',
        '2026-11-30 09:15:00', ['campus', 'study']],
    'coffee' => ['demo_maya', 'Coffee cart field notes',
        'The south quad coffee cart is quiet before 10. Here are two spots nearby to catch up with classmates.',
        '2026-11-30 12:40:00', ['campus', 'food']],
    'garden' => ['demo_jordan', 'Saturday garden cleanup',
        'We are meeting at the community garden at 9 to clear the paths and label the new seedlings.',
        '2026-11-30 11:10:00', ['campus', 'volunteering']],
    'trail' => ['demo_nina', 'A short sunset walk',
        'The overlook trail took about 35 minutes. Meet at the trailhead if you want to join next week.',
        '2026-11-30 10:30:00', ['outdoors', 'campus']],
    'swap' => ['demo_riley', 'Campus book swap',
        'Bring a book to the student union patio on Thursday. I will organize a table for textbooks and another for fiction.',
        '2026-12-02 14:20:00', ['campus', 'books', 'events']],
    'bikes' => ['demo_sam', 'Bike repair pop-up',
        'The repair station will have pumps, hex keys, and spare patches. Bring your bike or stop by to learn how to fix a flat.',
        '2026-12-02 09:05:00', ['campus', 'cycling', 'workshops']],
    'map' => ['demo_nina', 'A route with shade and water stops',
        'I marked the fountains and benches along the west loop. The path stays shaded for most of the afternoon.',
        '2026-12-01 16:15:00', ['outdoors', 'accessibility', 'wellness']],
    'tea' => ['demo_alex', 'Tea and board games',
        'We have three short games for the first round and a longer game if people want to stay after dinner.',
        '2026-12-01 13:45:00', ['games', 'food', 'events']],
    'photo' => ['demo_iman', 'Golden-hour photo walk',
        'Meet at the library steps. We will practice framing reflections and compare our favorite shots at the end.',
        '2026-12-01 09:30:00', ['photography', 'outdoors', 'campus']],
    'tutoring' => ['demo_taylor', 'Peer tutoring sign-up',
        'The first session covers Python loops and the second covers SQL joins. Add a question to the thread so we can prepare.',
        '2026-11-29 15:00:00', ['study', 'coding', 'workshops']],
    'tools' => ['demo_jordan', 'Community garden tool inventory',
        'The shed has six trowels and two rakes. Labels are on the inside door so volunteers can return tools to the right hooks.',
        '2026-11-29 10:30:00', ['volunteering', 'gardening', 'community']],
    'seeds' => ['demo_riley', 'Seed exchange table',
        'There are envelopes for herbs and flowers. Please label your seeds with the variety and planting month.',
        '2026-11-28 16:05:00', ['gardening', 'volunteering', 'events']],
    'films' => ['demo_iman', 'Short film screening night',
        'The program pairs two student films with a short discussion. Seats open fifteen minutes before the first film.',
        '2026-11-28 14:10:00', ['film', 'campus', 'events']],
    'planners' => ['demo_maya', 'Study planners that fit on one page',
        'I tried a weekly planner with two priority tasks per day and a separate box for homework deadlines.',
        '2026-11-28 11:15:00', ['study', 'wellness', 'productivity']],
    'playlist' => ['demo_alex', 'Instrumental study playlist',
        'I kept this set low-tempo so it still works in a shared room. Send me any piano tracks you like for the next one.',
        '2026-11-27 17:35:00', ['music', 'study', 'wellness']],
    'soup' => ['demo_taylor', 'One-pot soup for a rainy week',
        'I used chickpeas, tomatoes, and spinach. The leftovers packed well for lunch the next day.',
        '2026-11-27 11:50:00', ['food', 'recipes', 'community']],
    'safe-route' => ['demo_sam', 'A quieter route to campus',
        'The side streets have fewer cars before class. I noted where the protected lane ends and where it picks up again.',
        '2026-11-26 08:35:00', ['cycling', 'campus', 'outdoors']],
    'club' => ['demo_jordan', 'Volunteer orientation notes',
        'Next week we are pairing newcomers with returning volunteers. Sign-up sheets will be at the garden gate.',
        '2026-11-25 15:20:00', ['volunteering', 'community', 'campus']],
    'night' => ['demo_iman', 'Night photography notes',
        'A bench made a stable rest for the camera. Exposure times around one second were enough for the courtyard lights.',
        '2026-11-24 19:40:00', ['photography', 'campus', 'workshops']],
    'picnic' => ['demo_nina', 'Picnic spot near the main path',
        'The east lawn has tables beside the paved path and shade after noon. It is a short walk from the bus stop.',
        '2026-11-23 12:25:00', ['outdoors', 'accessibility', 'food']],
    'orientation' => ['demo_quinn', 'First-week campus checklist',
        'My list covers the library card, printer locations, and where to ask about student organization events.',
        '2026-11-22 10:00:00', ['campus', 'productivity', 'community']],
    'chess' => ['demo_alex', 'Casual chess table on Mondays',
        'I can bring a board and a clock. Beginners are welcome, and we can play without timers when people want to learn.',
        '2026-11-21 12:00:00', ['games', 'campus', 'community']],
];

$comments = [
    ['study', 'demo_jordan', 'positive', 'I will bring a few practice queries about joins.'],
    ['study', 'demo_nina', 'positive', 'The library meeting room is a great spot.'],
    ['garden', 'demo_maya', 'positive', 'I can bring spare gloves for the group.'],
    ['garden', 'demo_leo', 'negative', 'An earlier start would work better for me.'],
    ['trail', 'demo_avery', 'positive', 'The walking time is helpful for planning.'],
    ['swap', 'demo_maya', 'positive', 'I have two books for the fiction table.'],
    ['swap', 'demo_sam', 'positive', 'Sorting the tables by topic will make browsing easier.'],
    ['swap', 'demo_iman', 'negative', 'An evening hour would make this easier after class.'],
    ['swap', 'demo_avery', 'positive', 'I can help label the textbook table.'],
    ['bikes', 'demo_nina', 'positive', 'The flat-tire demo is exactly what I need.'],
    ['bikes', 'demo_alex', 'negative', 'I wish the table were closer to the bike racks.'],
    ['bikes', 'demo_casey', 'positive', 'I can bring a spare set of tire levers.'],
    ['map', 'demo_quinn', 'positive', 'The fountain locations are useful. Thanks for mapping them.'],
    ['map', 'demo_casey', 'positive', 'The bench notes helped us plan a break.'],
    ['map', 'demo_riley', 'positive', 'I tried the west loop and stayed in the shade most of the way.'],
    ['tea', 'demo_taylor', 'positive', 'Starting with short games worked well last time.'],
    ['tea', 'demo_avery', 'negative', 'The room was too noisy for longer games.'],
    ['photo', 'demo_riley', 'positive', 'The reflection exercise sounds fun.'],
    ['photo', 'demo_leo', 'negative', 'The meeting spot gets crowded around that hour.'],
    ['photo', 'demo_nina', 'positive', 'The courtyard has interesting glass reflections.'],
    ['tutoring', 'demo_maya', 'positive', 'Could we cover a left join example?'],
    ['tutoring', 'demo_sam', 'positive', 'Splitting the topics across sessions is helpful.'],
    ['tutoring', 'demo_casey', 'positive', 'Please include a practice problem with missing values.'],
    ['tools', 'demo_riley', 'positive', 'The shed labels made cleanup much faster.'],
    ['tools', 'demo_quinn', 'positive', 'I can add the spare gloves to the inventory.'],
    ['seeds', 'demo_jordan', 'positive', 'I will bring empty envelopes and markers.'],
    ['seeds', 'demo_taylor', 'positive', 'The planting month is helpful for beginners.'],
    ['films', 'demo_alex', 'positive', 'The discussion is my favorite part of these screenings.'],
    ['films', 'demo_leo', 'negative', 'I could not see well from the back row last time.'],
    ['planners', 'demo_nina', 'positive', 'Two priorities per day feels manageable.'],
    ['planners', 'demo_avery', 'positive', 'The deadline box makes the whole week easy to scan.'],
    ['playlist', 'demo_casey', 'positive', 'I used this set during a long reading session.'],
    ['soup', 'demo_riley', 'positive', 'It held up well when I reheated it the next day.'],
    ['soup', 'demo_jordan', 'positive', 'I swapped in kale and it worked with the same timing.'],
    ['safe-route', 'demo_iman', 'positive', 'The note about the protected lane was useful.'],
    ['safe-route', 'demo_leo', 'negative', 'The turn by the west gate felt awkward at rush hour.'],
    ['club', 'demo_taylor', 'positive', 'Pairing people made my first shift much easier.'],
    ['picnic', 'demo_casey', 'positive', 'The paved approach made it easy to carry lunch in.'],
    ['orientation', 'demo_maya', 'positive', 'The printer locations are worth bookmarking.'],
    ['orientation', 'demo_iman', 'positive', 'I used this when showing a new student around.'],
];

$follows = [
    ['demo_maya', 'demo_jordan'],
    ['demo_nina', 'demo_jordan'],
    ['demo_jordan', 'demo_maya'],
    ['demo_avery', 'demo_maya'],
    ['demo_jordan', 'demo_nina'],
    ['demo_maya', 'demo_nina'], ['demo_maya', 'demo_riley'], ['demo_maya', 'demo_taylor'],
    ['demo_jordan', 'demo_riley'], ['demo_jordan', 'demo_sam'],
    ['demo_nina', 'demo_riley'], ['demo_nina', 'demo_iman'], ['demo_nina', 'demo_maya'],
    ['demo_avery', 'demo_riley'], ['demo_avery', 'demo_nina'], ['demo_avery', 'demo_alex'],
    ['demo_leo', 'demo_jordan'], ['demo_leo', 'demo_sam'],
    ['demo_riley', 'demo_jordan'], ['demo_riley', 'demo_maya'], ['demo_riley', 'demo_quinn'],
    ['demo_sam', 'demo_nina'], ['demo_sam', 'demo_taylor'], ['demo_sam', 'demo_casey'],
    ['demo_alex', 'demo_iman'], ['demo_alex', 'demo_taylor'],
    ['demo_iman', 'demo_nina'], ['demo_iman', 'demo_alex'], ['demo_iman', 'demo_quinn'],
    ['demo_taylor', 'demo_maya'], ['demo_taylor', 'demo_sam'], ['demo_taylor', 'demo_casey'],
    ['demo_quinn', 'demo_iman'], ['demo_quinn', 'demo_maya'],
    ['demo_casey', 'demo_riley'], ['demo_casey', 'demo_taylor'], ['demo_casey', 'demo_sam'],
];

$demoPassword = 'SocialDemo2026!';
$passwordHash = password_hash($demoPassword, PASSWORD_DEFAULT);

$UserDBConnect->begin_transaction();

try {
    foreach ($accounts as [$username, $firstName, $lastName, $email, $phone]) {
        $existing = $UserDBConnect->execute_query(
            'SELECT email, created_at FROM Users WHERE username = ?',
            [$username]
        )->fetch_assoc();
        if ($existing) {
            if ($existing['email'] !== $email) {
                throw new RuntimeException("The demo username $username belongs to another account.");
            }
            if ($existing['created_at'] === '2026-11-29 12:00:00') {
                $UserDBConnect->execute_query(
                    'UPDATE Users SET created_at = ? WHERE username = ?',
                    ['2026-11-20 12:00:00', $username]
                );
            }
            continue;
        }
        $UserDBConnect->execute_query(
            'INSERT INTO Users (username, password, firstName, lastName, email, phone, created_at)
             VALUES (?, ?, ?, ?, ?, ?, ?)',
            [$username, $passwordHash, $firstName, $lastName, $email, $phone, '2026-11-20 12:00:00']
        );
    }

    $postIds = [];
    foreach ($posts as $key => [$author, $subject, $description, $createdAt, $tags]) {
        $existing = $UserDBConnect->execute_query(
            'SELECT blog_id FROM Blogs WHERE username = ? AND subject = ? AND created_at = ? ORDER BY blog_id LIMIT 1',
            [$author, $subject, $createdAt]
        )->fetch_assoc();
        if ($existing) {
            $postIds[$key] = $existing['blog_id'];
        } else {
            $UserDBConnect->execute_query(
                'INSERT INTO Blogs (username, subject, description, created_at) VALUES (?, ?, ?, ?)',
                [$author, $subject, $description, $createdAt]
            );
            $postIds[$key] = $UserDBConnect->insert_id;
        }

        foreach ($tags as $tag) {
            $UserDBConnect->execute_query(
                'INSERT INTO Tags (tag) VALUES (?) ON DUPLICATE KEY UPDATE tag = Tags.tag',
                [$tag]
            );
            $UserDBConnect->execute_query(
                'INSERT INTO BlogTags (blog_id, tag_id) SELECT ?, Tags.tag_id FROM Tags WHERE tag = ?
                 ON DUPLICATE KEY UPDATE tag_id = BlogTags.tag_id',
                [$postIds[$key], $tag]
            );
        }
    }

    foreach ($comments as $index => [$post, $commenter, $sentiment, $description]) {
        $postId = $postIds[$post];
        $existing = $UserDBConnect->execute_query(
            'SELECT comment_id FROM Comments WHERE blog_id = ? AND commenter = ?',
            [$postId, $commenter]
        )->fetch_assoc();
        if ($existing) {
            continue;
        }
        $createdAt = (new DateTimeImmutable($posts[$post][3]))
            ->modify('+' . (35 + 7 * $index) . ' minutes')
            ->format('Y-m-d H:i:s');
        $UserDBConnect->execute_query(
            'INSERT INTO Comments (blog_id, commenter, sentiment, description, created_at)
             VALUES (?, ?, ?, ?, ?)',
            [$postId, $commenter, $sentiment, $description, $createdAt]
        );
    }

    foreach ($follows as $follow) {
        $UserDBConnect->execute_query(
            'INSERT INTO Followers (follower_username, followed_username) VALUES (?, ?)
             ON DUPLICATE KEY UPDATE followed_username = Followers.followed_username',
            $follow
        );
    }

    $UserDBConnect->commit();
    printf("Demo data loaded. Sign in as demo_maya with password %s.\n", $demoPassword);
} catch (Throwable $error) {
    $UserDBConnect->rollback();
    fwrite(STDERR, "Demo data was rolled back: " . $error->getMessage() . PHP_EOL);
    exit(1);
}
