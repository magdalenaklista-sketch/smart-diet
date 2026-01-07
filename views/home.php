<div class="grid grid-3">
    <div class="card stat-card">
        <div class="stat-label">Calories Consumed</div>
        <div class="stat-value"><?= $todayCalories ?></div>
        <div style="color: var(--text-light); margin-top:0.5rem;">of <?= $dailyTarget ?> kcal target</div>
    </div>
    <div class="card stat-card">
        <div class="stat-label">Remaining</div>
        <div class="stat-value" style="color: <?= ($dailyTarget - $todayCalories) < 0 ? 'var(--danger)' : 'var(--success)' ?>">
            <?= $dailyTarget - $todayCalories ?>
        </div>
        <div style="color: var(--text-light); margin-top:0.5rem;">kcal</div>
    </div>
    <div class="card stat-card">
        <div class="stat-label">Protein</div>
        <div class="stat-value" style="color: var(--secondary);"><?= $todayProtein ?>g</div>
        <div style="color: var(--text-light); margin-top:0.5rem;">Total Today</div>
    </div>
</div>

<div class="grid grid-2 mt-4">
    <div class="card">
        <h3>Nutrition Breakdown</h3>
        <canvas id="nutritionChart"></canvas>
    </div>
    
    <div class="card">
        <h3>Start Smart Actions</h3>
        <?php if (empty($logs)): ?>
            <div style="text-align:center; padding: 2rem; color: var(--text-light);">
                <p>No food logged today.</p>
                <a href="/entry"><button>Log Your First Meal</button></a>
            </div>
        <?php else: ?>
            <ul style="padding-left: 1.5rem;">
                <?php foreach ($logs as $log): 
                    $analysis = json_decode($log['ai_analysis'], true);
                ?>
                    <li style="margin-bottom: 0.5rem;">
                        <strong><?= htmlspecialchars($log['food_description']) ?>:</strong> 
                        <?= htmlspecialchars($analysis['advice'] ?? '') ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>
</div>

<script>
    const ctx = document.getElementById('nutritionChart').getContext('2d');
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Protein', 'Fat', 'Carbs'],
            datasets: [{
                data: [<?= $todayProtein ?>, <?= $todayFat ?>, <?= $todayCarbs ?>],
                backgroundColor: ['#10b981', '#f59e0b', '#3b82f6'],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
</script>
