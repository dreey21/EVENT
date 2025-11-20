<!-- AI-Powered Insights Widget -->
<div class="bg-white rounded-xl shadow-sm border border-gray-100 mb-8">
    <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-blue-50 to-blue-50">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                    </svg>
                </div>
                <div>
                    <h2 class="text-lg font-semibold text-gray-900 flex items-center">
                        AI-Powered Insights
                        
                    </h2>
                    <p class="text-sm text-gray-600 mt-0.5">Daily overview</p>
                </div>
            </div>
            <div class="flex items-center space-x-2">
                <div class="inline-flex items-center bg-gray-100 rounded-lg p-1">
                    <button onclick="loadAISummary('daily')" 
                            data-period="daily"
                            class="period-btn px-3 py-1.5 text-xs font-medium rounded-md transition-all duration-200 text-gray-600 hover:text-gray-900">
                        Daily
                    </button>
                    <button onclick="loadAISummary('weekly')" 
                            data-period="weekly"
                            class="period-btn px-3 py-1.5 text-xs font-medium rounded-md transition-all duration-200 text-gray-600 hover:text-gray-900">
                        Weekly
                    </button>
                    <button onclick="loadAISummary('monthly')" 
                            data-period="monthly"
                            class="period-btn px-3 py-1.5 text-xs font-medium rounded-md transition-all duration-200 bg-white text-blue-600 shadow-sm">
                        Monthly
                    </button>
                </div>
                <button onclick="regenerateAISummary()" 
                        class="p-2 text-gray-600 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-colors"
                        title="Regenerate summary">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div id="ai-summary-container" class="p-6">
        <div class="flex items-center justify-center py-8">
            <div class="animate-pulse flex space-x-4">
                <div class="flex-1 space-y-4 py-1">
                    <div class="h-4 bg-gray-200 rounded w-3/4"></div>
                    <div class="space-y-3">
                        <div class="h-4 bg-gray-200 rounded"></div>
                        <div class="h-4 bg-gray-200 rounded w-5/6"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Key Insights Section -->
    <div id="key-insights-container" class="px-6 pb-6"></div>
</div>

<style>
.ai-summary-content {
    line-height: 1.8;
    color: #374151;
    font-size: 0.95rem;
}
.period-btn.active {
    background-color: white;
    color: #2563eb;
    box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1);
}

.period-btn:not(.active) {
    color: #6b7280;
}

.period-btn:not(.active):hover {
    color: #111827;
}
.ai-summary-content strong {
    display: block;
    color: #1f2937;
    font-weight: 600;
    font-size: 1rem;
    margin-top: 20px;
    margin-bottom: 10px;
    padding-bottom: 8px;
    border-bottom: 2px solid #f3f4f6;
}

.ai-summary-content strong:first-child {
    margin-top: 0;
}

/* Status Badge */
.status-badge {
    display: inline-flex;
    align-items: center;
    padding: 6px 12px;
    border-radius: 9999px;
    font-size: 0.875rem;
    font-weight: 500;
    margin-bottom: 16px;
}

#customAlertModal .bg-white {
    transform: scale(0.95);
    opacity: 0;
    transition: all 0.2s ease-out;
}

#customAlertModal .bg-white.scale-100 {
    transform: scale(1);
    opacity: 1;
}

.status-positive {
    background-color: #d1fae5;
    color: #065f46;
}

.status-neutral {
    background-color: #fef3c7;
    color: #92400e;
}

.status-warning {
    background-color: #fee2e2;
    color: #991b1b;
}

.ai-summary-content {
    line-height: 1.6;
    color: #374151;
    font-size: 0.875rem;
}

.ai-summary-content strong {
    display: block;
    color: #1f2937;
    font-weight: 600;
    font-size: 0.9rem;
    margin-top: 12px;
    margin-bottom: 6px;
    padding-bottom: 4px;
    border-bottom: 1px solid #e5e7eb;
}

.ai-summary-content strong:first-child {
    margin-top: 0;
}

.ai-summary-content p {
    margin-bottom: 8px;
    line-height: 1.5;
}

.ai-summary-content ul {
    list-style: none;
    padding-left: 0;
    margin: 6px 0;
}

.ai-summary-content ul li {
    padding-left: 20px;
    position: relative;
    margin-bottom: 6px;
    line-height: 1.5;
    font-size: 0.875rem;
}

.ai-summary-content ul li:before {
    content: "•";
    position: absolute;
    left: 8px;
    color: #2563eb;
    font-weight: bold;
    font-size: 1em;
}

.ai-summary-content ol {
    list-style: none;
    counter-reset: item;
    padding-left: 0;
    margin: 6px 0;
}

.ai-summary-content ol li {
    counter-increment: item;
    padding-left: 24px;
    position: relative;
    margin-bottom: 6px;
    line-height: 1.5;
    font-size: 0.875rem;
}

.ai-summary-content ol li:before {
    content: counter(item) ".";
    position: absolute;
    left: 6px;
    color: #2563eb;
    font-weight: 600;
    font-size: 0.85em;
}

/* Updated timestamp */
.updated-timestamp {
    font-size: 0.75rem;
    color: #9ca3af;
    margin-top: 16px;
    padding-top: 16px;
    border-top: 1px solid #f3f4f6;
}

/* Key Insights Cards */
.insight-card {
    padding: 12px 16px;
    border-radius: 8px;
    margin-bottom: 8px;
    border-left: 4px solid;
    transition: all 0.2s ease;
}

.insight-card:hover {
    transform: translateX(4px);
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

.insight-card.warning {
    background-color: #fef3c7;
    border-left-color: #f59e0b;
}

.insight-card.info {
    background-color: #dbeafe;
    border-left-color: #3b82f6;
}

.insight-card.critical {
    background-color: #fee2e2;
    border-left-color: #ef4444;
}

.insight-card .insight-title {
    font-weight: 600;
    font-size: 0.875rem;
    margin-bottom: 4px;
    color: #1f2937;
}

.insight-card .insight-description {
    font-size: 0.8125rem;
    color: #4b5563;
    line-height: 1.5;
}

.insight-card .insight-impact {
    font-size: 0.75rem;
    color: #6b7280;
    margin-top: 4px;
    font-style: italic;
}
</style>

<script>
let currentAIPeriod = 'monthly';

// Load AI summary on page load
document.addEventListener('DOMContentLoaded', function() {
    loadAISummary('monthly');
});

async function loadAISummary(period = 'monthly') {
    currentAIPeriod = period;

    // Update active button state
    document.querySelectorAll('.period-btn').forEach(btn => {
        if (btn.dataset.period === period) {
            btn.classList.add('active', 'bg-white', 'text-blue-600', 'shadow-sm');
            btn.classList.remove('text-gray-600');
        } else {
            btn.classList.remove('active', 'bg-white', 'text-blue-600', 'shadow-sm');
            btn.classList.add('text-gray-600');
        }
    });
    
    // Get container elements (ONLY ONCE!)
    const container = document.getElementById('ai-summary-container');
    const insightsContainer = document.getElementById('key-insights-container');
    
    // Show loading state
    container.innerHTML = `
        <div class="flex items-center justify-center py-8">
            <div class="animate-pulse flex space-x-4 w-full">
                <div class="flex-1 space-y-4 py-1">
                    <div class="h-4 bg-gray-200 rounded w-3/4"></div>
                    <div class="space-y-3">
                        <div class="h-4 bg-gray-200 rounded"></div>
                        <div class="h-4 bg-gray-200 rounded w-5/6"></div>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    try {
        const response = await fetch(`/admin/dashboard/ai-summary?period=${period}`, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        });
        
        const data = await response.json();
        
        if (data.success && data.summary) {
            displayAISummary(data.summary, container, insightsContainer);
        } else {
            // Show empty state - NO ALERT on page load
            container.innerHTML = `
                <div class="text-center py-12">
                    <div class="mx-auto w-16 h-16 bg-blue-50 rounded-full flex items-center justify-center mb-4">
                        <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">No AI Summary Available</h3>
                    <p class="text-sm text-gray-600 mb-6">
                        ${data.message || 'Generate your first AI-powered insights by clicking the button below.'}
                    </p>
                    <button onclick="regenerateAISummary()" 
                            class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition-colors">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                        Generate AI Summary
                    </button>
                </div>
            `;
            insightsContainer.innerHTML = '';
        }
    } catch (error) {
        console.error('Error loading AI summary:', error);
        // Only show alert for actual errors, not missing data
        showCustomAlert(
            'Error Loading Insights',
            'Unable to load AI insights. Please try again.',
            'error'
        );
        container.innerHTML = `
            <div class="text-center py-8">
                <p class="text-red-500 mb-4">Error loading AI insights. Please try again.</p>
                <button onclick="loadAISummary('${period}')" 
                        class="text-sm text-blue-600 hover:text-blue-700 font-medium">
                    Retry
                </button>
            </div>
        `;
    }
}

function displayAISummary(summary, container, insightsContainer) {
    const sentimentBadge = getSentimentBadge(summary.sentiment_score);
    
    let formattedSummary = summary.summary;
    
    // Step 1: Convert **bold** to HTML
    formattedSummary = formattedSummary.replace(/\*\*([^*]+)\*\*/g, '<strong>$1</strong>');
    
    // Step 2: Split into sections by double line breaks
    let sections = formattedSummary.split('\n\n');
    
    formattedSummary = sections.map(section => {
        section = section.trim();
        
        // Handle bullet lists
        if (section.match(/^[•\-\*]/m)) {
            const items = section.split('\n')
                .filter(line => line.trim())
                .map(line => line.replace(/^[•\-\*]\s*/, '').trim())
                .map(item => `<li>${item}</li>`)
                .join('');
            return `<ul>${items}</ul>`;
        }
        
        // Handle numbered lists
        if (section.match(/^\d+\./m)) {
            const items = section.split('\n')
                .filter(line => line.trim())
                .map(line => line.replace(/^\d+\.\s*/, '').trim())
                .map(item => `<li>${item}</li>`)
                .join('');
            return `<ol>${items}</ol>`;
        }
        
        // Regular paragraph
        return `<p>${section}</p>`;
    }).join('');
    
    container.innerHTML = `
        ${sentimentBadge}
        <div class="ai-summary-content">
            ${formattedSummary}
        </div>
        <div class="updated-timestamp">
            Updated ${formatTimestamp(summary.updated_at)} • Generated in ${summary.generation_time_ms}ms
        </div>
    `;
    
    // Display key insights
    if (summary.insights && summary.insights.length > 0) {
        const insightsHTML = summary.insights.slice(0, 3).map(insight => `
            <div class="insight-card ${insight.severity}">
                <div class="insight-title">${escapeHtml(insight.title)}</div>
                <div class="insight-description">${escapeHtml(insight.description)}</div>
                ${insight.impact ? `<div class="insight-impact">Impact: ${insight.impact}</div>` : ''}
            </div>
        `).join('');
        
        insightsContainer.innerHTML = `
            <div class="border-t border-gray-100 pt-4">
                <h3 class="text-sm font-semibold text-gray-900 mb-3 flex items-center">
                    <svg class="w-4 h-4 mr-2 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"></path>
                        <path fill-rule="evenodd" d="M4 5a2 2 0 012-2 3 3 0 003 3h2a3 3 0 003-3 2 2 0 012 2v11a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm3 4a1 1 0 000 2h.01a1 1 0 100-2H7zm3 0a1 1 0 000 2h3a1 1 0 100-2h-3zm-3 4a1 1 0 100 2h.01a1 1 0 100-2H7zm3 0a1 1 0 100 2h3a1 1 0 100-2h-3z" clip-rule="evenodd"></path>
                    </svg>
                    Key Insights
                </h3>
                ${insightsHTML}
            </div>
        `;
    } else {
        insightsContainer.innerHTML = '';
    }
}

function getSentimentBadge(score) {
    let badgeClass, icon, text;
    
    if (score >= 0.7) {
        badgeClass = 'status-positive';
        icon = `<svg class="w-4 h-4 mr-1.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM7 9a1 1 0 100-2 1 1 0 000 2zm7-1a1 1 0 11-2 0 1 1 0 012 0zm-7.536 5.879a1 1 0 001.415 0 3 3 0 014.242 0 1 1 0 001.415-1.415 5 5 0 00-7.072 0 1 1 0 000 1.415z" clip-rule="evenodd"></path></svg>`;
        text = 'Positive';
    } else if (score >= 0.4) {
        badgeClass = 'status-neutral';
        icon = `<svg class="w-4 h-4 mr-1.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM7 9a1 1 0 100-2 1 1 0 000 2zm7-1a1 1 0 11-2 0 1 1 0 012 0zm-5 6a1 1 0 011-1h2a1 1 0 110 2H9a1 1 0 01-1-1z" clip-rule="evenodd"></path></svg>`;
        text = 'Neutral';
    } else {
        badgeClass = 'status-warning';
        icon = `<svg class="w-4 h-4 mr-1.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM7 9a1 1 0 100-2 1 1 0 000 2zm7-1a1 1 0 11-2 0 1 1 0 012 0zm-5 7a1 1 0 011-1h2a1 1 0 110 2H9a1 1 0 01-1-1z" clip-rule="evenodd"></path></svg>`;
        text = 'Needs Attention';
    }
    
    return `
        <div class="status-badge ${badgeClass} mb-4">
            ${icon}
            <span>Overall Status: ${text}</span>
        </div>
    `;
}

async function regenerateAISummary() {
    const button = event.target.closest('button');
    const svg = button.querySelector('svg');
    svg.classList.add('animate-spin');
    
    try {
        const response = await fetch(`/admin/dashboard/regenerate-summary?period=${currentAIPeriod}`, {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        });
        
        const data = await response.json();
        
        if (data.success) {
            await loadAISummary(currentAIPeriod);
            showCustomAlert(
                'Summary Generated',
                'AI insights have been successfully generated.',
                'success'
            );
        } else {
            showCustomAlert(
                'Generation Failed',
                data.message || 'Failed to regenerate summary. Please try again.',
                'error'
            );
        }
    } catch (error) {
        console.error('Error regenerating summary:', error);
        showCustomAlert(
            'Error',
            'Error regenerating summary. Please try again.',
            'error'
        );
    } finally {
        svg.classList.remove('animate-spin');
    }
}

function formatTimestamp(timestamp) {
    const date = new Date(timestamp);
    const now = new Date();
    const diffMs = now - date;
    const diffMins = Math.floor(diffMs / 60000);
    
    if (diffMins < 1) return 'just now';
    if (diffMins < 60) return `${diffMins} minute${diffMins > 1 ? 's' : ''} ago`;
    
    const diffHours = Math.floor(diffMins / 60);
    if (diffHours < 24) return `${diffHours} hour${diffHours > 1 ? 's' : ''} ago`;
    
    return date.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}
</script><?php /**PATH C:\Users\Innotech\Desktop\Event\resources\views/components/ai-dashboard-summary.blade.php ENDPATH**/ ?>