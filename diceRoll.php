<?php
// =============================================================
// DICE ROLL GAME (light style)
// The PHP up here does the thinking: it reads the form, rolls
// the dice, and works out the results. The HTML further down
// only displays what this section prepared.
// =============================================================


// ---------- STEP 1: GAME DATA ----------
$faceNameSingular = array("One", "Two", "Three", "Four", "Five", "Six");
$faceNamePlural   = array("Ones", "Twos", "Threes", "Fours", "Fives", "Sixes");

// The only round counts the player is allowed to choose
$roundChoices  = array(1, 3, 5, 10, 15, 20);
$defaultRounds = 5;


// ---------- STEP 2: FUNCTIONS ----------
// These functions return a value instead of echoing it. That lets
// the HTML below decide exactly where each piece of text appears.

// Returns true when both dice show the same number
function checkForDoubles($die1, $die2) {
    return $die1 === $die2;
}

// Returns a sentence that describes the two dice
function getRollText($die1, $die2) {
    global $faceNameSingular;
    global $faceNamePlural;

    if (checkForDoubles($die1, $die2)) {
        return "The roll was double " . $faceNamePlural[$die1 - 1];
    } else {
        return "The roll was a " . $faceNameSingular[$die1 - 1] . " and a " . $faceNameSingular[$die2 - 1];
    }
}

// Returns the nickname sentence for special totals.
// Totals without a nickname return an empty string.
function getScoreText($score) {
    $scoreText = "";

    switch ($score) {
        case 2:
            $scoreText = "You rolled snake eyes!";
            break;
        case 3:
            $scoreText = "You rolled a loose deuce!";
            break;
        case 5:
            $scoreText = "You rolled a fever five!";
            break;
        case 7:
            $scoreText = "You rolled a natural!";
            break;
        case 9:
            $scoreText = "You rolled a nina!";
            break;
        case 11:
            $scoreText = "You rolled a yo-leven!";
            break;
        case 12:
            $scoreText = "You rolled boxcars!";
            break;
    }

    return $scoreText;
}


// ---------- STEP 3: FORM PROCESSING ----------
// Starting values. These are used when the page first opens,
// before the player has clicked anything.
$selectedRounds = $defaultRounds;
$gameWasPlayed  = false;
$errorMessage   = "";
$roundResults   = array();
$doublesCount   = 0;

// This block only runs after the player clicks "Roll Dice"
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // INPUT IS RECEIVED HERE.
    // filter_input() reads $_POST["rounds"] and gives back a whole
    // number, or false/null if the value is missing or not a number.
    $submittedRounds = filter_input(INPUT_POST, "rounds", FILTER_VALIDATE_INT);

    // Never trust a form value. Only accept a number from our own list.
    if (in_array($submittedRounds, $roundChoices, true)) {
        $selectedRounds = $submittedRounds;
        $gameWasPlayed  = true;

        // Play one round each time through the loop
        for ($roundNumber = 1; $roundNumber <= $selectedRounds; $roundNumber++) {

            // DICE ARE ROLLED HERE
            $die1 = rand(1, 6);
            $die2 = rand(1, 6);

            // RESULTS ARE CALCULATED HERE
            $score   = $die1 + $die2;
            $doubles = checkForDoubles($die1, $die2);

            if ($doubles === true) {
                $doublesCount++;
            }

            // Save this round so the HTML below can display it later
            $roundResults[] = array(
                "round"     => $roundNumber,
                "die1"      => $die1,
                "die2"      => $die2,
                "score"     => $score,
                "doubles"   => $doubles,
                "rollText"  => getRollText($die1, $die2),
                "scoreText" => getScoreText($score)
            );
        }
    } else {
        $errorMessage = "Please choose a number of rounds from the list.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dice Roll Game</title>
    <style>
        /* =========================================================
           The look: clean and light. White cards on a soft
           blue-gray page, navy text, one blue accent, and coral
           for doubles. Flat colors and only three small animations.
           ========================================================= */

        /* ---------- 1. Color palette ---------- */
        /* Each color is named once here and reused below with var(). */
        :root {
            --page: #eef2f8;
            --card: #ffffff;
            --ink: #16213a;
            --muted: #5c6880;
            --line: #dbe2ee;
            --blue: #2f5fe3;
            --blue-dark: #2148b8;
            --blue-soft: #e8eeff;
            --coral: #e8563a;
            --coral-dark: #b23a22;
            --coral-soft: #fff0eb;
            --shadow: 0 10px 30px rgba(22, 33, 58, 0.1);
        }

        /* ---------- 2. Page basics ---------- */
        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            padding: 32px 16px 48px;
            background-color: var(--page);
            color: var(--ink);
            font-family: system-ui, -apple-system, "Segoe UI", Arial, sans-serif;
            font-size: 1rem;
            line-height: 1.5;
        }

        h1 {
            margin: 0 0 6px;
            font-size: clamp(1.8rem, 6vw, 2.5rem);
            font-weight: 800;
            letter-spacing: -0.02em;
            line-height: 1.15;
        }

        h2 {
            margin: 0;
            font-size: 1.35rem;
            font-weight: 800;
        }

        /* ---------- 3. Centered game container ---------- */
        .game {
            max-width: 680px;
            margin: 0 auto;
            padding: 36px 32px;
            background-color: var(--card);
            border-radius: 24px;
            box-shadow: var(--shadow);
            animation: rise 0.5s ease-out backwards;
        }

        /* ---------- 4. Header ---------- */
        .game-header {
            text-align: center;
        }

        .hero-dice {
            display: flex;
            justify-content: center;
            gap: 14px;
            margin-bottom: 18px;
        }

        /* The two header dice are tilted and gently bob up and down */
        .hero-dice .die {
            rotate: -10deg;
            animation: bob 1.6s ease-in-out infinite alternate;
        }

        .hero-dice .die + .die {
            rotate: 10deg;
            animation-delay: -0.8s;
        }

        .tagline {
            margin: 0;
            color: var(--muted);
        }

        /* ---------- 5. Form: dropdown and button ---------- */
        .roll-form {
            display: flex;
            align-items: flex-end;
            gap: 14px;
            margin: 28px 0;
            padding: 18px;
            background-color: var(--blue-soft);
            border-radius: 16px;
            scroll-margin-top: 24px;
        }

        .field {
            flex: 1;
        }

        .roll-form label {
            display: block;
            margin-bottom: 6px;
            font-size: 0.9rem;
            font-weight: 700;
        }

        select,
        button {
            min-height: 48px;
            border-radius: 12px;
            font: inherit;
        }

        select {
            width: 100%;
            padding: 0 14px;
            background-color: #ffffff;
            color: var(--ink);
            border: 1px solid #7f8ca6;
        }

        button {
            padding: 0 28px;
            background-color: var(--blue);
            color: #ffffff;
            border: none;
            font-weight: 700;
            cursor: pointer;
            transition: background-color 0.15s ease, transform 0.15s ease, box-shadow 0.15s ease;
        }

        button:hover {
            background-color: var(--blue-dark);
            transform: translateY(-2px);
            box-shadow: 0 8px 18px rgba(47, 95, 227, 0.35);
        }

        button:active {
            transform: translateY(0);
            box-shadow: none;
        }

        /* A clear outline for people who move around with the keyboard */
        select:focus-visible,
        button:focus-visible,
        a:focus-visible {
            outline: 3px solid var(--ink);
            outline-offset: 2px;
        }

        .error {
            margin: 0 0 24px;
            padding: 12px 16px;
            background-color: var(--coral-soft);
            color: var(--coral-dark);
            border-left: 5px solid var(--coral);
            border-radius: 10px;
            font-weight: 600;
        }

        /* ---------- 6. Dice, drawn with CSS ---------- */
        /* The square is the die. Each pip (dot) is a small round gradient
           used as a background image and placed with background-position. */
        .die {
            --die-color: #ffffff;
            --pip-color: var(--ink);
            --pip: radial-gradient(circle closest-side, var(--pip-color) 0 86%, transparent 96%);

            display: inline-block;
            flex: none;
            width: 48px;
            height: 48px;
            background-color: var(--die-color);
            background-repeat: no-repeat;
            background-size: 22% 22%;
            border: 2px solid var(--ink);
            border-radius: 22%;
        }

        /* One background image per pip, then one position per pip */
        .face-1 { background-image: var(--pip);
                  background-position: 50% 50%; }
        .face-2 { background-image: var(--pip), var(--pip);
                  background-position: 18% 18%, 82% 82%; }
        .face-3 { background-image: var(--pip), var(--pip), var(--pip);
                  background-position: 18% 18%, 50% 50%, 82% 82%; }
        .face-4 { background-image: var(--pip), var(--pip), var(--pip), var(--pip);
                  background-position: 18% 18%, 82% 18%, 18% 82%, 82% 82%; }
        .face-5 { background-image: var(--pip), var(--pip), var(--pip), var(--pip), var(--pip);
                  background-position: 18% 18%, 82% 18%, 50% 50%, 18% 82%, 82% 82%; }
        .face-6 { background-image: var(--pip), var(--pip), var(--pip), var(--pip), var(--pip), var(--pip);
                  background-position: 18% 18%, 82% 18%, 18% 50%, 82% 50%, 18% 82%, 82% 82%; }

        /* A blue die for the header */
        .die.accent {
            --die-color: var(--blue);
            --pip-color: #ffffff;
            border-color: var(--blue-dark);
        }

        /* Coral dice for rounds that were doubles */
        .round-card.doubles .die {
            --die-color: var(--coral);
            --pip-color: #ffffff;
            border-color: var(--coral-dark);
        }

        /* ---------- 7. Instructions ---------- */
        .instructions h2 {
            margin-bottom: 8px;
        }

        .steps {
            margin: 0 0 16px;
            padding-left: 24px;
        }

        .steps li {
            padding: 10px 0 10px 6px;
            border-bottom: 1px solid var(--line);
        }

        /* ::marker styles the list numbers themselves */
        .steps li::marker {
            color: var(--blue);
            font-weight: 800;
        }

        .hint {
            margin: 0;
            color: var(--muted);
        }

        /* ---------- 8. Results: one card per round ---------- */
        .results-header {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 8px 16px;
            margin-bottom: 16px;
        }

        .rounds-played {
            margin: 0;
            padding: 4px 14px;
            background-color: var(--page);
            color: var(--muted);
            border-radius: 999px;
            font-size: 0.95rem;
        }

        .rounds-played strong {
            color: var(--ink);
        }

        .round-list {
            margin: 0;
            padding: 0;
            list-style: none;
        }

        /* Each card is a grid with three named areas: dice, text, total.
           --order comes from the HTML. It makes each card wait a little
           longer than the one before, so they appear one by one. */
        .round-card {
            display: grid;
            grid-template-columns: auto 1fr auto;
            grid-template-areas: "dice text total";
            align-items: center;
            gap: 16px;
            margin-bottom: 12px;
            padding: 16px 18px;
            background-color: var(--card);
            border: 1px solid var(--line);
            border-radius: 16px;
            animation: rise 0.4s ease-out calc(var(--order) * 70ms) backwards;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .round-card:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow);
        }

        .round-card.doubles {
            background-color: var(--coral-soft);
            border-color: #f3b9aa;
        }

        .dice {
            grid-area: dice;
            display: flex;
            gap: 8px;
        }

        /* The dice pop in just after their card appears */
        .round-card .die {
            animation: pop 0.4s ease-out calc(var(--order) * 70ms + 150ms) backwards;
        }

        .round-card .die + .die {
            animation-delay: calc(var(--order) * 70ms + 230ms);
        }

        .round-text {
            grid-area: text;
        }

        .round-card h3 {
            margin: 0 0 2px;
            color: var(--muted);
            font-size: 0.78rem;
            letter-spacing: 0.1em;
            text-transform: uppercase;
        }

        .doubles-tag {
            display: inline-block;
            margin-left: 6px;
            padding: 1px 9px;
            background-color: var(--coral-dark);
            color: #ffffff;
            border-radius: 999px;
            font-size: 0.7rem;
        }

        .roll-text {
            margin: 0;
            font-size: 1.05rem;
            font-weight: 600;
        }

        /* The nickname, shown as a small blue badge */
        .score-text {
            display: inline-block;
            margin: 6px 0 0;
            padding: 2px 12px;
            background-color: var(--blue-soft);
            color: var(--blue-dark);
            border-radius: 999px;
            font-size: 0.9rem;
            font-weight: 700;
        }

        /* The round total, in a rounded square */
        .total {
            grid-area: total;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            width: 64px;
            height: 64px;
            margin: 0;
            background-color: var(--blue-soft);
            border-radius: 16px;
        }

        .total-label {
            color: var(--muted);
            font-size: 0.62rem;
            font-weight: 700;
            letter-spacing: 0.1em;
            line-height: 1.2;
            text-transform: uppercase;
        }

        .total-number {
            color: var(--blue-dark);
            font-size: 1.6rem;
            font-weight: 800;
            line-height: 1.1;
        }

        .round-card.doubles .total {
            background-color: #ffffff;
            border: 2px solid var(--coral);
        }

        .round-card.doubles .total-number {
            color: var(--coral-dark);
        }

        /* ---------- 9. Final summary ---------- */
        /* The one dark block on the page, so the ending stands out */
        .summary {
            margin-top: 24px;
            padding: 26px 20px;
            background-color: var(--ink);
            color: #ffffff;
            border-radius: 20px;
            text-align: center;
            animation: rise 0.5s ease-out calc(var(--order) * 70ms + 200ms) backwards;
        }

        .summary-text {
            margin: 4px 0 16px;
            font-size: 1.2rem;
            font-weight: 600;
        }

        .summary-number {
            margin: 0 4px;
            color: #ff9d87;
            font-size: 2.6rem;
            font-weight: 800;
            line-height: 1;
            vertical-align: middle;
        }

        /* One dot per round. Bright dots are the rounds that were doubles. */
        .tracker {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 8px;
        }

        .tracker-dot {
            width: 12px;
            height: 12px;
            background-color: rgba(255, 255, 255, 0.25);
            border-radius: 50%;
        }

        .tracker-dot.doubles {
            background-color: #ff7a5c;
        }

        .tracker-note {
            margin: 10px 0 0;
            color: #c5cee0;
            font-size: 0.9rem;
        }

        .play-again {
            margin: 20px 0 0;
            text-align: center;
        }

        .play-again a {
            color: var(--blue-dark);
            font-weight: 700;
        }

        /* ---------- 10. Animations ---------- */
        /* Each @keyframes block describes one movement. The rules above
           choose which one to play, for how long, and after what delay.
           "backwards" in those rules means: hold the starting pose
           while waiting for the delay to finish. */

        /* Fade in while sliding up (the container, cards, and summary) */
        @keyframes rise {
            from { opacity: 0; transform: translateY(16px); }
        }

        /* Grow from small with a little twist (the dice in each card) */
        @keyframes pop {
            from { opacity: 0; transform: scale(0.5) rotate(-20deg); }
        }

        /* Move up a few pixels and back (the header dice) */
        @keyframes bob {
            to { transform: translateY(-8px); }
        }

        /* ---------- 11. Small screens ---------- */
        @media (max-width: 520px) {
            body {
                padding: 16px 10px 32px;
            }

            .game {
                padding: 28px 18px;
            }

            /* Stack the dropdown above a full-width button */
            .roll-form {
                flex-direction: column;
                align-items: stretch;
            }

            /* Dice and total share the first row, the text gets its own row */
            .round-card {
                grid-template-columns: 1fr auto;
                grid-template-areas:
                    "dice total"
                    "text text";
            }
        }

        /* ---------- 12. Respect "reduce motion" settings ---------- */
        /* Some people turn animations off on their device.
           This switches every animation off for them. */
        @media (prefers-reduced-motion: reduce) {
            html {
                scroll-behavior: auto;
            }

            *,
            *::before,
            *::after {
                animation: none !important;
                transition: none !important;
            }
        }
    </style>
</head>
<body>
    <main class="game">

        <header class="game-header">
            <!-- Decorative dice. aria-hidden tells screen readers to skip them. -->
            <div class="hero-dice" aria-hidden="true">
                <span class="die face-5"></span>
                <span class="die face-2 accent"></span>
            </div>
            <h1>Let's Roll Some Dice!</h1>
            <p class="tagline">Roll two dice each round and see how many doubles you get.</p>
        </header>

        <!-- THE FORM: always shown, so the player can change the rounds and play again.
             PHP_SELF is this page's own address. It comes from the URL the visitor typed,
             so it is escaped with htmlspecialchars() before being printed. -->
        <form id="roll-form" class="roll-form" method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
            <div class="field">
                <label for="rounds">Number of rounds</label>
                <select id="rounds" name="rounds">
                    <?php foreach ($roundChoices as $choice): ?>
                        <option value="<?php echo $choice; ?>"<?php if ($choice === $selectedRounds) { echo " selected"; } ?>>
                            <?php echo $choice; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit">Roll Dice</button>
        </form>

        <?php
        // OUTPUT IS DISPLAYED FROM HERE DOWN.
        // "if (...):" with "endif;" works the same as "if (...) { }".
        // It is just easier to read when PHP is mixed in with HTML.
        ?>

        <?php if ($errorMessage !== ""): ?>
            <p class="error" role="alert"><?php echo htmlspecialchars($errorMessage); ?></p>
        <?php endif; ?>

        <?php if ($gameWasPlayed): ?>

            <!-- RESULTS: shown only after a valid form submission -->
            <section>
                <div class="results-header">
                    <h2>Your Results</h2>
                    <p class="rounds-played">
                        Rounds played: <strong><?php echo htmlspecialchars($selectedRounds); ?></strong>
                    </p>
                </div>

                <!-- One card per round.
                     style="--order: ..." hands the round number to the CSS, which uses
                     it to delay each card's animation so they appear one after another.
                     class="die face-4" picks which die face the CSS draws. -->
                <ol class="round-list">
                    <?php foreach ($roundResults as $result): ?>
                        <li class="round-card<?php if ($result["doubles"]) { echo " doubles"; } ?>" style="--order: <?php echo $result["round"]; ?>">

                            <div class="dice" aria-hidden="true">
                                <span class="die face-<?php echo $result["die1"]; ?>"></span>
                                <span class="die face-<?php echo $result["die2"]; ?>"></span>
                            </div>

                            <div class="round-text">
                                <h3>
                                    Round <?php echo $result["round"]; ?>
                                    <?php if ($result["doubles"]): ?>
                                        <span class="doubles-tag">Doubles!</span>
                                    <?php endif; ?>
                                </h3>
                                <p class="roll-text"><?php echo $result["rollText"]; ?></p>
                                <?php if ($result["scoreText"] !== ""): ?>
                                    <p class="score-text"><?php echo $result["scoreText"]; ?></p>
                                <?php endif; ?>
                            </div>

                            <p class="total">
                                <span class="total-label">Total</span>
                                <span class="total-number"><?php echo $result["score"]; ?></span>
                            </p>

                        </li>
                    <?php endforeach; ?>
                </ol>

                <!-- Final summary, shown after all the rounds -->
                <div class="summary" style="--order: <?php echo htmlspecialchars($selectedRounds); ?>">
                    <h2>Final Summary</h2>
                    <p class="summary-text">
                        Doubles occurred on
                        <strong class="summary-number"><?php echo $doublesCount; ?></strong>
                        of your rolls
                    </p>

                    <!-- A picture of the game: one dot per round, bright for doubles -->
                    <div class="tracker" aria-hidden="true">
                        <?php foreach ($roundResults as $result): ?>
                            <span class="tracker-dot<?php if ($result["doubles"]) { echo " doubles"; } ?>"></span>
                        <?php endforeach; ?>
                    </div>
                    <p class="tracker-note" aria-hidden="true">One dot per round. Bright dots were doubles.</p>
                </div>

                <p class="play-again">
                    <a href="#roll-form"><span aria-hidden="true">&uarr;</span> Change rounds and roll again</a>
                </p>
            </section>

        <?php else: ?>

            <!-- INSTRUCTIONS: shown until the player rolls for the first time -->
            <section class="instructions">
                <h2>How to Play</h2>
                <ol class="steps">
                    <li>Choose how many rounds you want to play.</li>
                    <li>Click <strong>Roll Dice</strong>.</li>
                    <li>Each round rolls two dice and adds them together for your score.</li>
                    <li>At the end, you will see how many rounds were doubles.</li>
                </ol>
                <p class="hint">Some totals have nicknames. A 2 is "snake eyes" and a 12 is "boxcars".</p>
            </section>

        <?php endif; ?>
    </main>
</body>
</html>
