<div class="grid grid-2">
    <div>
        <div class="card">
            <h2>Add Food Entry</h2>
            <p>Describe what you ate, and the AI will estimate calories and nutrients.</p>
            <form method="POST" action="/entry" id="entryForm">
                <div class="form-group">
                    <label>Food Description</label>
                    <textarea name="description" rows="4" placeholder="e.g. One bowl of chicken porridge with egg and crackers" required></textarea>
                </div>
                <button type="submit" id="analyzeBtn">Analyze & Add</button>
            </form>
            <div id="loading" style="display:none; margin-top:1rem; color: var(--primary);">
                <span class="loader"></span> AI is analyzing your food...
            </div>
        </div>
    </div>

    <div>
        <div class="card" id="resultsCard" style="<?= isset($lastLog) ? '' : 'display:none;' ?>">
            <h3>Last Analysis</h3>
            <?php if (isset($lastLog)): ?>
                <?php $analysis = json_decode($lastLog['ai_analysis'], true); ?>
                <div class="stat-value"><?= $lastLog['calories'] ?> <span style="font-size:1rem; color:var(--text-light);">kcal</span></div>
                
                <div class="mt-4">
                    <div style="display:flex; justify-content:space-between; font-size:0.9rem;">
                        <span>Protein</span>
                        <span><?= $lastLog['protein'] ?>g</span>
                    </div>
                    <div class="nutrient-bar"><div class="nutrient-fill" style="width: <?= min(($lastLog['protein']/150)*100, 100) ?>%"></div></div>
                </div>
                
                <div class="mt-4">
                    <div style="display:flex; justify-content:space-between; font-size:0.9rem;">
                        <span>Carbs</span>
                        <span><?= $lastLog['carbs'] ?>g</span>
                    </div>
                    <div class="nutrient-bar"><div class="nutrient-fill" style="width: <?= min(($lastLog['carbs']/300)*100, 100) ?>%"></div></div>
                </div>

                <div class="mt-4">
                    <div style="display:flex; justify-content:space-between; font-size:0.9rem;">
                        <span>Fat</span>
                        <span><?= $lastLog['fat'] ?>g</span>
                    </div>
                    <div class="nutrient-bar"><div class="nutrient-fill" style="width: <?= min(($lastLog['fat']/100)*100, 100) ?>%"></div></div>
                </div>

                <div class="mt-4" style="background:#ecfdf5; padding:1rem; border-radius:0.5rem; color:#065f46; font-size: 0.9rem;">
                    <strong>Start Smart Advice:</strong><br>
                    <?= htmlspecialchars($analysis['advice'] ?? 'No advice available.') ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="card mt-4">
    <h3>Recent Entries</h3>
    <table style="width:100%; text-align:left; border-collapse: collapse;">
        <thead>
            <tr style="border-bottom: 2px solid #e2e8f0;">
                <th style="padding:0.75rem;">Time</th>
                <th style="padding:0.75rem;">Food</th>
                <th style="padding:0.75rem;">Calories</th>
                <th style="padding:0.75rem;">Nutrients (P/C/F)</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($recentLogs as $log): ?>
            <tr style="border-bottom: 1px solid #f1f5f9;">
                <td style="padding:0.75rem; color:var(--text-light); font-size:0.9rem;">
                    <?= date('H:i', strtotime($log['created_at'])) ?>
                </td>
                <td style="padding:0.75rem; font-weight:500;"><?= htmlspecialchars($log['food_description']) ?></td>
                <td style="padding:0.75rem;"><?= $log['calories'] ?> kcal</td>
                <td style="padding:0.75rem; font-size:0.9rem;">
                    <?= $log['protein'] ?>g / <?= $log['carbs'] ?>g / <?= $log['fat'] ?>g
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<script>
    document.getElementById('entryForm').addEventListener('submit', function() {
        document.getElementById('analyzeBtn').disabled = true;
        document.getElementById('loading').style.display = 'block';
    });
</script>
