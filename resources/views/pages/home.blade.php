@extends('layouts.master')

@section('title', 'CareerAI - AI-Powered Resume Analysis for Job Seekers')
@section('meta_title', 'CareerAI - AI-Powered Resume Analysis for Job Seekers')
@section('meta_description', 'CareerAI - AI-Powered Resume Analysis for Job Seekers')

@section('content')
<!-- HERO -->
<section class="hero" aria-labelledby="hero-heading">
    <div class="hero-bg" aria-hidden="true"></div>

    <div class="hero-badge">
        <span class="dot" aria-hidden="true"></span>
        AI-Powered Resume Analysis
    </div>

    <h1 id="hero-heading">Your resume, <em>scored</em> and perfected</h1>

    <p class="hero-sub">Upload your resume and get instant AI feedback — ATS compatibility score, keyword gaps, impact improvements, and a clear action plan to land more interviews.</p>

    <div class="hero-actions">
        <a href="/register" class="btn btn-hero">Analyse My Resume Free →</a>
        <a href="#how-it-works" class="btn btn-outline">See how it works</a>
    </div>

    <!-- Score Card Preview -->
    <div class="score-preview" role="img" aria-label="Sample resume score card showing 78 overall score">
        <div class="score-preview-header">
            <span class="score-preview-title">Resume Score Report</span>
            <span class="score-preview-status">Analysis Complete</span>
        </div>
        <div class="score-ring-row">
            <div class="score-ring">
                <svg viewBox="0 0 72 72" fill="none">
                    <circle cx="36" cy="36" r="28" stroke="var(--color-divider)" stroke-width="6" />
                    <circle cx="36" cy="36" r="28" stroke="var(--color-primary)" stroke-width="6"
                        stroke-dasharray="175.93" stroke-dashoffset="37.4" stroke-linecap="round"
                        transform="rotate(-90 36 36)" />
                    <text x="36" y="32" text-anchor="middle" font-family="Instrument Serif, serif" font-size="18" fill="var(--color-text)">78</text>
                    <text x="36" y="44" text-anchor="middle" font-family="Inter, sans-serif" font-size="7" fill="var(--color-text-muted)" letter-spacing="0.5">Overall</text>
                </svg>
                <div class="score-ring-label">Overall Score</div>
            </div>
            <div class="score-ring">
                <svg viewBox="0 0 72 72" fill="none">
                    <circle cx="36" cy="36" r="28" stroke="var(--color-divider)" stroke-width="6" />
                    <circle cx="36" cy="36" r="28" stroke="#e8b84f" stroke-width="6"
                        stroke-dasharray="175.93" stroke-dashoffset="52.8" stroke-linecap="round"
                        transform="rotate(-90 36 36)" />
                    <text x="36" y="32" text-anchor="middle" font-family="Instrument Serif, serif" font-size="18" fill="var(--color-text)">70</text>
                    <text x="36" y="44" text-anchor="middle" font-family="Inter, sans-serif" font-size="7" fill="var(--color-text-muted)" letter-spacing="0.5">ATS</text>
                </svg>
                <div class="score-ring-label">ATS Score</div>
            </div>
            <div class="score-ring">
                <svg viewBox="0 0 72 72" fill="none">
                    <circle cx="36" cy="36" r="28" stroke="var(--color-divider)" stroke-width="6" />
                    <circle cx="36" cy="36" r="28" stroke="var(--color-primary)" stroke-width="6"
                        stroke-dasharray="175.93" stroke-dashoffset="17.6" stroke-linecap="round"
                        transform="rotate(-90 36 36)" />
                    <text x="36" y="32" text-anchor="middle" font-family="Instrument Serif, serif" font-size="18" fill="var(--color-text)">90</text>
                    <text x="36" y="44" text-anchor="middle" font-family="Inter, sans-serif" font-size="7" fill="var(--color-text-muted)" letter-spacing="0.5">Clarity</text>
                </svg>
                <div class="score-ring-label">Clarity</div>
            </div>
        </div>
        <div class="score-bars">
            <div class="score-bar-row">
                <span class="score-bar-label">Impact</span>
                <div class="score-bar-track">
                    <div class="score-bar-fill" style="width:68%"></div>
                </div>
                <span class="score-bar-val">68</span>
            </div>
            <div class="score-bar-row">
                <span class="score-bar-label">Keywords</span>
                <div class="score-bar-track">
                    <div class="score-bar-fill" style="width:74%"></div>
                </div>
                <span class="score-bar-val">74</span>
            </div>
            <div class="score-bar-row">
                <span class="score-bar-label">Format</span>
                <div class="score-bar-track">
                    <div class="score-bar-fill" style="width:85%"></div>
                </div>
                <span class="score-bar-val">85</span>
            </div>
        </div>
    </div>

    <div class="hero-trust" role="list">
        <div class="hero-trust-item" role="listitem">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path d="M20 6L9 17l-5-5" />
            </svg>
            No credit card required
        </div>
        <div class="hero-trust-item" role="listitem">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path d="M20 6L9 17l-5-5" />
            </svg>
            Results in under 30 seconds
        </div>
        <div class="hero-trust-item" role="listitem">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path d="M20 6L9 17l-5-5" />
            </svg>
            Powered by Gemini AI
        </div>
    </div>
</section>

<!-- STATS -->
<section class="stats-section" aria-label="Platform statistics">
    <div class="container">
        <div class="stats-grid">
            <div class="fade-in">
                <div class="stat-num">50k+</div>
                <div class="stat-label">Resumes Analysed</div>
            </div>
            <div class="fade-in">
                <div class="stat-num">4.8★</div>
                <div class="stat-label">Average Rating</div>
            </div>
            <div class="fade-in">
                <div class="stat-num">3×</div>
                <div class="stat-label">More Interviews</div>
            </div>
            <div class="fade-in">
                <div class="stat-num">30s</div>
                <div class="stat-label">Analysis Time</div>
            </div>
        </div>
    </div>
</section>

<!-- HOW IT WORKS -->
<section id="how-it-works" aria-labelledby="how-title">
    <div class="container">
        <div class="section-label">How it works</div>
        <h2 class="section-title" id="how-title">From upload to<br><em style="font-style:italic;font-family:var(--font-display)">actionable insight</em> in seconds</h2>
        <p class="section-sub">No fluff, no waiting. Our AI reads your resume the same way an ATS system does — then tells you exactly what to fix.</p>

        <div class="how-grid">
            <article class="how-card fade-in">
                <div class="how-num" aria-hidden="true">01</div>
                <h3>Upload Your Resume</h3>
                <p>Drag and drop your PDF or Word file. We securely process it and extract every piece of content — experience, skills, formatting, and more.</p>
            </article>
            <article class="how-card fade-in">
                <div class="how-num" aria-hidden="true">02</div>
                <h3>AI Analyses Everything</h3>
                <p>Gemini AI scores your resume across 7 dimensions — ATS compatibility, clarity, keyword density, impact, action verbs, format, and overall strength.</p>
            </article>
            <article class="how-card fade-in">
                <div class="how-num" aria-hidden="true">03</div>
                <h3>Get Your Action Plan</h3>
                <p>Receive a prioritised list of improvements, section-by-section feedback, weak phrase replacements, and missing keyword suggestions.</p>
            </article>
            <article class="how-card fade-in">
                <div class="how-num" aria-hidden="true">04</div>
                <h3>Land More Interviews</h3>
                <p>Apply the fixes, re-upload, and watch your score improve. Users who follow our recommendations get 3× more interview callbacks on average.</p>
            </article>
        </div>
    </div>
</section>

<!-- FEATURES -->
<section id="features" class="features-section" aria-labelledby="features-title">
    <div class="container">
        <div class="section-label">Features</div>
        <h2 class="section-title" id="features-title">Everything your resume needs<br>to <em style="font-style:italic;font-family:var(--font-display)">get noticed</em></h2>

        <div class="features-grid">
            <article class="feature-card large fade-in">
                <div>
                    <div class="feature-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <circle cx="12" cy="12" r="10" />
                            <path d="M12 8v4l3 3" />
                        </svg>
                    </div>
                    <h3>ATS Compatibility Score</h3>
                    <p>Most resumes are filtered out by Applicant Tracking Systems before a human ever reads them. We simulate ATS parsing and show you exactly which keywords are missing, what formatting breaks parsing, and how to fix it.</p>
                </div>
                <div style="background:var(--color-surface-offset);border-radius:var(--radius-xl);padding:var(--space-6);border:1px solid var(--color-border);">
                    <div style="font-size:var(--text-xs);color:var(--color-text-muted);margin-bottom:var(--space-4);font-weight:600;">ATS Issues Found</div>
                    <div style="display:flex;flex-direction:column;gap:var(--space-3);">
                        <div style="display:flex;align-items:center;gap:var(--space-3);font-size:var(--text-xs);">
                            <span style="width:6px;height:6px;border-radius:50%;background:#e8b84f;flex-shrink:0;"></span>
                            <span style="color:var(--color-text-muted);">Missing keyword: "machine learning"</span>
                        </div>
                        <div style="display:flex;align-items:center;gap:var(--space-3);font-size:var(--text-xs);">
                            <span style="width:6px;height:6px;border-radius:50%;background:var(--color-primary);flex-shrink:0;"></span>
                            <span style="color:var(--color-text-muted);">Tables detected — may not parse</span>
                        </div>
                        <div style="display:flex;align-items:center;gap:var(--space-3);font-size:var(--text-xs);">
                            <span style="width:6px;height:6px;border-radius:50%;background:#e8b84f;flex-shrink:0;"></span>
                            <span style="color:var(--color-text-muted);">No quantified achievements in Exp.</span>
                        </div>
                        <div style="display:flex;align-items:center;gap:var(--space-3);font-size:var(--text-xs);">
                            <span style="width:6px;height:6px;border-radius:50%;background:var(--color-primary);flex-shrink:0;"></span>
                            <span style="color:var(--color-text-muted);">Weak verb: "responsible for"</span>
                        </div>
                    </div>
                </div>
            </article>

            <article class="feature-card fade-in">
                <div class="feature-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z" />
                        <path d="M14 2v6h6M16 13H8M16 17H8M10 9H8" />
                    </svg>
                </div>
                <h3>Section-by-Section Feedback</h3>
                <p>Detailed feedback for every section of your resume — summary, experience, education, skills. Know exactly what each section does well and what to change.</p>
            </article>

            <article class="feature-card fade-in">
                <div class="feature-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z" />
                    </svg>
                </div>
                <h3>Action Verb Replacements</h3>
                <p>Weak phrases like "responsible for" and "worked on" are flagged and replaced with powerful action verbs that communicate real impact to recruiters.</p>
            </article>

            <article class="feature-card fade-in">
                <div class="feature-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <circle cx="11" cy="11" r="8" />
                        <path d="M21 21l-4.35-4.35" />
                    </svg>
                </div>
                <h3>Keyword Gap Analysis</h3>
                <p>Identify missing industry-specific keywords for your target role. Our AI cross-references your resume against thousands of job descriptions to surface the gaps.</p>
            </article>

            <article class="feature-card fade-in">
                <div class="feature-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <polyline points="22 12 18 12 15 21 9 3 6 12 2 12" />
                    </svg>
                </div>
                <h3>Score History &amp; Tracking</h3>
                <p>Track your resume score over multiple versions. See exactly how your changes improved each dimension and know when you've reached interview-ready quality.</p>
            </article>
        </div>
    </div>
</section>

<!-- PRICING -->
<section id="pricing" aria-labelledby="pricing-title">
    <div class="container">
        <div style="text-align:center">
            <div class="section-label">Pricing</div>
            <h2 class="section-title" id="pricing-title">Simple, transparent pricing</h2>
            <p class="section-sub" style="margin-inline:auto;">Start free. Upgrade when you need more power. No hidden fees, no auto-renewals unless you choose.</p>
        </div>

        <div class="pricing-grid">
            <!-- Free -->
            <article class="plan-card fade-in" aria-label="Free plan">
                <div class="plan-name">Starter</div>
                <div class="plan-price">₹0 <span>forever</span></div>
                <div class="plan-period">No credit card needed</div>
                <div class="plan-divider"></div>
                <ul class="plan-features" role="list">
                    <li class="plan-feature"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                            <path d="M20 6L9 17l-5-5" />
                        </svg>3 resume analyses/month</li>
                    <li class="plan-feature"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                            <path d="M20 6L9 17l-5-5" />
                        </svg>Overall score &amp; 7 sub-scores</li>
                    <li class="plan-feature"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                            <path d="M20 6L9 17l-5-5" />
                        </svg>Top 3 improvement tips</li>
                    <li class="plan-feature"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                            <path d="M20 6L9 17l-5-5" />
                        </svg>ATS issues summary</li>
                    <li class="plan-feature muted"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="M18 6L6 18M6 6l12 12" />
                        </svg>Section-by-section feedback</li>
                    <li class="plan-feature muted"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="M18 6L6 18M6 6l12 12" />
                        </svg>Keyword gap analysis</li>
                    <li class="plan-feature muted"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="M18 6L6 18M6 6l12 12" />
                        </svg>Score history tracking</li>
                </ul>
                <a href="/register" class="plan-cta plan-cta-outline">Get started free</a>
            </article>

            <!-- Pro -->
            <article class="plan-card featured fade-in" aria-label="Pro plan, most popular">
                <div class="plan-badge" aria-label="Most popular">Most Popular</div>
                <div class="plan-name">Pro</div>
                <div class="plan-price">₹299 <span>/ month</span></div>
                <div class="plan-period">Billed monthly · Cancel anytime</div>
                <div class="plan-divider"></div>
                <ul class="plan-features" role="list">
                    <li class="plan-feature"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                            <path d="M20 6L9 17l-5-5" />
                        </svg>Unlimited resume analyses</li>
                    <li class="plan-feature"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                            <path d="M20 6L9 17l-5-5" />
                        </svg>Overall score &amp; 7 sub-scores</li>
                    <li class="plan-feature"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                            <path d="M20 6L9 17l-5-5" />
                        </svg>Full improvement action plan</li>
                    <li class="plan-feature"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                            <path d="M20 6L9 17l-5-5" />
                        </svg>ATS deep-dive report</li>
                    <li class="plan-feature"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                            <path d="M20 6L9 17l-5-5" />
                        </svg>Section-by-section feedback</li>
                    <li class="plan-feature"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                            <path d="M20 6L9 17l-5-5" />
                        </svg>Keyword gap analysis</li>
                    <li class="plan-feature"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                            <path d="M20 6L9 17l-5-5" />
                        </svg>Score history &amp; tracking</li>
                </ul>
                <a href="/register" class="plan-cta plan-cta-primary">Start Pro — ₹299/mo</a>
            </article>

            <!-- Enterprise -->
            <article class="plan-card fade-in" aria-label="Enterprise plan">
                <div class="plan-name">Enterprise</div>
                <div class="plan-price">₹999 <span>/ month</span></div>
                <div class="plan-period">Billed monthly · Up to 10 users</div>
                <div class="plan-divider"></div>
                <ul class="plan-features" role="list">
                    <li class="plan-feature"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                            <path d="M20 6L9 17l-5-5" />
                        </svg>Everything in Pro</li>
                    <li class="plan-feature"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                            <path d="M20 6L9 17l-5-5" />
                        </svg>Team management dashboard</li>
                    <li class="plan-feature"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                            <path d="M20 6L9 17l-5-5" />
                        </svg>Bulk resume upload &amp; analysis</li>
                    <li class="plan-feature"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                            <path d="M20 6L9 17l-5-5" />
                        </svg>API access for integrations</li>
                    <li class="plan-feature"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                            <path d="M20 6L9 17l-5-5" />
                        </svg>Priority support (24h SLA)</li>
                    <li class="plan-feature"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                            <path d="M20 6L9 17l-5-5" />
                        </svg>Custom branding options</li>
                    <li class="plan-feature"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                            <path d="M20 6L9 17l-5-5" />
                        </svg>Candidate comparison tools</li>
                </ul>
                <a href="/contact" class="plan-cta plan-cta-outline">Contact sales</a>
            </article>
        </div>

        <p style="text-align:center;margin-top:var(--space-8);font-size:var(--text-xs);color:var(--color-text-faint);">
            💳 Secure payments via Razorpay · 🔒 Your resume data is never shared · ↩ 7-day money-back guarantee on all paid plans
        </p>
    </div>
</section>

<!-- TESTIMONIALS -->
<section aria-labelledby="testi-title" style="background:var(--color-surface);border-top:1px solid var(--color-divider);">
    <div class="container">
        <div style="text-align:center">
            <div class="section-label">Testimonials</div>
            <h2 class="section-title" id="testi-title">What job seekers are saying</h2>
        </div>
        <div class="testi-grid">
            <article class="testi-card fade-in">
                <div class="testi-stars" aria-label="5 out of 5 stars">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2" />
                    </svg>
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2" />
                    </svg>
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2" />
                    </svg>
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2" />
                    </svg>
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2" />
                    </svg>
                </div>
                <blockquote>"I applied to 30 jobs and heard nothing for a month. CareerAI found 8 ATS issues I had no idea about. After fixing them, I got 4 interview calls in the first week."</blockquote>
                <div class="testi-author">
                    <div class="testi-avatar" aria-hidden="true">PR</div>
                    <div>
                        <div class="testi-name">Priya R.</div>
                        <div class="testi-role">Software Engineer, Bengaluru</div>
                    </div>
                </div>
            </article>
            <article class="testi-card fade-in">
                <div class="testi-stars" aria-label="5 out of 5 stars">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2" />
                    </svg>
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2" />
                    </svg>
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2" />
                    </svg>
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2" />
                    </svg>
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2" />
                    </svg>
                </div>
                <blockquote>"The keyword gap analysis alone is worth the Pro subscription. Didn't realise I was missing 12 important terms from my industry. Resume score went from 61 to 87 in two revisions."</blockquote>
                <div class="testi-author">
                    <div class="testi-avatar" aria-hidden="true">AS</div>
                    <div>
                        <div class="testi-name">Arjun S.</div>
                        <div class="testi-role">Product Manager, Delhi</div>
                    </div>
                </div>
            </article>
            <article class="testi-card fade-in">
                <div class="testi-stars" aria-label="5 out of 5 stars">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2" />
                    </svg>
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2" />
                    </svg>
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2" />
                    </svg>
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2" />
                    </svg>
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2" />
                    </svg>
                </div>
                <blockquote>"As a career counsellor, I use the Enterprise plan with all my clients. The bulk analysis feature saves hours and the reports are clear enough that clients understand exactly what to improve."</blockquote>
                <div class="testi-author">
                    <div class="testi-avatar" aria-hidden="true">NK</div>
                    <div>
                        <div class="testi-name">Neha K.</div>
                        <div class="testi-role">Career Counsellor, Mumbai</div>
                    </div>
                </div>
            </article>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="cta-section" aria-labelledby="cta-heading">
    <div class="container">
        <div class="cta-card fade-in">
            <div class="section-label" style="text-align:center">Get started today</div>
            <h2 class="section-title" id="cta-heading" style="text-align:center;margin-inline:auto;">
                Your dream job is one<br><em style="font-style:italic;font-family:var(--font-display);color:var(--color-primary)">better resume</em> away
            </h2>
            <p style="color:var(--color-text-muted);font-size:var(--text-base);margin-bottom:var(--space-8);text-align:center;max-width:44ch;margin-inline:auto;line-height:1.7;">
                Join thousands of job seekers who've already improved their resumes and landed better interviews. Your first 3 analyses are completely free.
            </p>
            <div style="display:flex;gap:var(--space-3);justify-content:center;flex-wrap:wrap;">
                <a href="/register" class="btn btn-hero">Analyse My Resume — It's Free</a>
            </div>
        </div>
    </div>
</section>
@endsection