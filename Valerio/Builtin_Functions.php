<?php 
    // NAME: Valerio, Sean Elleri C. 
    // SECTION AND SUBJECT: CYB-201 | 6DWEB
    // DATE: January 15, 2026
    $change = "Setsuna F. Seiei";
    $count = "I am Gundam.";
    $remrep = "But if you go beyond love it becomes hatred.";
    $otherstr = "Gundam Exia, Gundam 00 Raiser, Gundam 00 Qan(t)";
    $otherint = 16;

    include "includes/header.php";
?>  
        <h2>Given:</h2>
        <p><b>For Changing the Case of Character:</b> "<?= $change ?>"</p>
        <p><b>For Counting Characters and Words:</b> "<?= $count ?>"</p>
        <p><b>For Removing and Replacing Characters:</b> "<?= $remrep ?>"</p>
        <p><b>For Other 9 or more Built-in Functions:</b> "<?= $otherstr ?> and <?= $otherint ?>"</p>
        <!-- CHANGE -->
        <h2>Changing the Case of Characters </h2>
        <div class = "table">
            <table>
                <thead>
                    <tr>
                        <th>PHP Built-In Function</th>
                        <th>Function</th>
                        <th>Example</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Lowercase</td>
                        <td>strtolower($string)</td>
                        <td><?= strtolower($change) ?></td>
                    </tr>
                    <tr>
                        <td>Uppercase</td>
                        <td>strtoupper($string)</td>
                        <td><?= strtoupper($change) ?></td>
                    </tr>
                    <tr>
                        <td>Capitalize</td>
                        <td>$ucwords($string)</td>
                        <td><?= ucwords($change) ?></td>
                    </tr>
                </tbody>
            </table>
        </div>
        <!-- COUNT -->
        <h2>Counting Characters and Words</h2>
        <div class = "table">
            <table>
                <thead>
                    <tr>
                        <th>PHP Built-In Function</th>
                        <th>Function</th>
                        <th>Example</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Number of Characters</td>
                        <td>strlen($string)</td>
                        <td><?= strlen($count) ?></td>
                    </tr>
                    <tr>
                        <td>Number of Words</td>
                        <td>str_word_count($string)</td>
                        <td><?= str_word_count($count) ?></td>
                    </tr>
                </tbody>
            </table>
        </div>
        <!-- REMOVE AND REPLACE -->
        <h2>Removing and Replacing Characters</h2>
        <div class = "table">
            <table>
                <thead>
                    <tr>
                        <th>PHP Built-In Function</th>
                        <th>Function</th>
                        <th>Example</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Remove whitespaces from left</td>
                        <td>ltrim($string, [, $delete])</td>
                        <td><?= ltrim($remrep) ?></td>
                    </tr>
                    <tr>
                        <td>Remove whitespaces from right</td>
                        <td>rtrim($string, [, $delete])</td>
                        <td><?= rtrim($remrep) ?></td>
                    </tr>
                    <tr>
                        <td>Remove whitespaces from left and right</td>
                        <td>trim($string, [, $delete])</td>
                        <td><?= trim($remrep) ?></td>
                    </tr>
                    <tr>
                        <td>String replace</td>
                        <td>str_replace($old, $new, $string)</td>
                        <td><?= str_replace('hatred', 'resentment', $remrep) ?></td>
                    </tr>
                    <tr>
                        <td>String ireplace</td>
                        <td>str_ireplace($old, $new, $string)</td>
                        <td><?= str_ireplace('hatred', 'resentment', $remrep) ?></td>
                    </tr>
                    <tr>
                        <td>String repeat</td>
                        <td>str_repeat($string, $repeats)</td>
                        <td><?= str_repeat($remrep, 2) ?></td>
                    </tr>
                </tbody>
            </table>
        </div>
        <!-- OTHER -->
        <h2>Other Built-in Functions</h2>
        <div class = "table">
            <table>
                <thead>
                    <tr>
                        <th>PHP Built-In Function</th>
                        <th>Function</th>
                        <th>Example</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Returns position of first match for substring (case-sensitive)</td>
                        <td>strpos($string, $substring[, $offset])</td>
                        <td><?= strpos($otherstr, 'Exia') ?></td>
                    </tr>
                    <tr>
                        <td>Case-insensitive version of strpos()</td>
                        <td>stripos($string, $substring[, $offset])	</td>
                        <td><?= stripos($otherstr, 'exia') ?></td>
                    </tr>
                    <tr>
                        <td>Returns position of last match for substring (case-sensitive)</td>
                        <td>strrpos($string, $substring[, $offset])</td>
                        <td><?= strrpos($otherstr, 'Gundam') ?></td>
                    </tr>
                    <tr>
                        <td>Case-insensitive version of strpos()</td>
                        <td>strripos($string, $substring[, $offset])</td>
                        <td><?= strripos($otherstr, 'gundam') ?></td>
                    </tr>
                    <tr>
                        <td>Returns text from first occurrences of a substring (including the substring) to the end of the string (case-sensitive)</td>
                        <td>strstr($string, $substring)</td>
                        <td><?= strstr($otherstr, 'Gundam') ?></td>
                    </tr>
                    <tr>
                        <td>Case-sensitive version of strstr()</td>
                        <td>stristr($string, $substring)</td>
                        <td><?= stristr($otherstr, 'gundam') ?></td>
                    </tr>
                    <tr>
                        <td>Returns characters from the position specified in $offset to the end of the string.</td>
                        <td>substr($string, $substring[, $characters])</td>
                        <td><?= substr($otherstr, 31) ?></td>
                    </tr>
                    <tr>
                        <td>Returns the square root of a number.</td>
                        <td>sqrt($number)</td>
                        <td><?= sqrt($otherint) ?></td>
                    </tr>
                    <tr>
                        <td>Checks if a value is a number (either an integer or a float)</td>
                        <td>is_numeric($number)</td>
                        <td><?= is_numeric($otherint) ?></td>
                    </tr>
                </tbody>
            </table>
        </div>
            <br>
            <br>
            <br>
<?php 
    include "includes/footer.php";
?>