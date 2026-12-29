@php($preview = $project['preview'])

@switch($preview)
    @case('pos')
        <div class="mock mock--pos">
            <div class="mock-chrome">
                <span class="mock-dots"><i></i><i></i><i></i></span>
                <span class="mock-url">pos-system.local/checkout</span>
                <span class="mock-chrome-badge">Open shift</span>
            </div>
            <div class="mock-pos">
                <div class="mock-pos-products">
                    <div class="mock-search">Search products…</div>
                    <div class="mock-pos-grid">
                        <div class="mock-pos-item"><span class="pos-icon pos-icon--orange">☕</span><b>Iced Latte</b><small>2,500 K</small></div>
                        <div class="mock-pos-item"><span class="pos-icon pos-icon--lime">🍵</span><b>Green Tea</b><small>2,000 K</small></div>
                        <div class="mock-pos-item"><span class="pos-icon pos-icon--sky">🥪</span><b>Sandwich</b><small>3,500 K</small></div>
                        <div class="mock-pos-item"><span class="pos-icon pos-icon--pink">🍰</span><b>Cake Slice</b><small>4,000 K</small></div>
                        <div class="mock-pos-item"><span class="pos-icon pos-icon--orange">🥤</span><b>Juice</b><small>2,500 K</small></div>
                        <div class="mock-pos-item"><span class="pos-icon pos-icon--lime">🍪</span><b>Cookie</b><small>1,500 K</small></div>
                        <div class="mock-pos-item"><span class="pos-icon pos-icon--pink">🧋</span><b>Bubble Tea</b><small>3,000 K</small></div>
                        <div class="mock-pos-item"><span class="pos-icon pos-icon--sky">🍚</span><b>Fried Rice</b><small>4,500 K</small></div>
                        <div class="mock-pos-item"><span class="pos-icon pos-icon--orange">💧</span><b>Water</b><small>500 K</small></div>
                    </div>
                </div>
                <aside class="mock-pos-cart">
                    <div class="mock-pos-cart-head"><b>Current order</b><small>#1042 · 4 items</small></div>
                    <div class="mock-pos-line"><span>Iced Latte × 2</span><b>5,000 K</b></div>
                    <div class="mock-pos-line"><span>Sandwich × 1</span><b>3,500 K</b></div>
                    <div class="mock-pos-line"><span>Cake Slice × 1</span><b>4,000 K</b></div>
                    <div class="mock-pos-total"><span>Total</span><b>12,500 K</b></div>
                    <span class="mock-btn mock-pos-pay">Charge</span>
                </aside>
            </div>
        </div>
        @break

    @case('eir')
        <div class="mock mock--eir">
            <div class="mock-chrome">
                <span class="mock-dots"><i></i><i></i><i></i></span>
                <span class="mock-url">eir-method.local/solver</span>
                <span class="mock-chrome-badge">Numerical methods</span>
            </div>
            <div class="mock-eir">
                <div class="mock-eir-form">
                    <b>ODE Solver</b>
                    <small>dy/dx = f(x, y)</small>
                    <div class="mock-eir-field">f(x, y) = x + y</div>
                    <div class="mock-eir-row"><span>x₀ = 0</span><span>y₀ = 1</span></div>
                    <div class="mock-eir-row"><span>h = 0.1</span><span>x = 0.3</span></div>
                    <span class="mock-btn">Solve</span>
                </div>
                <div class="mock-eir-result">
                    <div class="mock-eir-result-head"><b>Results at x = 0.3</b><small>h = 0.1</small></div>
                    <div class="mock-eir-table">
                        <div class="mock-eir-tr mock-eir-th"><span>Method</span><span>y</span></div>
                        <div class="mock-eir-tr"><span>Euler</span><b>1.390</b></div>
                        <div class="mock-eir-tr"><span>Improved Euler</span><b>1.419</b></div>
                        <div class="mock-eir-tr"><span>Runge-Kutta</span><b>1.428</b></div>
                    </div>
                </div>
            </div>
        </div>
        @break

    @case('newton')
        <div class="mock mock--newton">
            <div class="mock-chrome">
                <span class="mock-dots"><i></i><i></i><i></i></span>
                <span class="mock-url">newtons-method.local/solver</span>
                <span class="mock-chrome-badge">Newton’s Method</span>
            </div>
            <div class="mock-newton">
                <div class="mock-newton-main">
                    <b class="mock-newton-title">Newton’s Method</b>
                    <small class="mock-newton-sub">Find the root of a polynomial by iteration</small>
                    <div class="mock-newton-tip">
                        <span>Not sure what to enter? Press check to see an example.</span>
                        <em>Check</em>
                    </div>
                    <div class="mock-newton-field">
                        <small>Enter the highest exponent you want to solve</small>
                        <div class="mock-newton-input"><span>3</span><em>OK</em></div>
                    </div>
                    <span class="mock-btn mock-newton-submit">Submit</span>
                </div>
                <div class="mock-newton-panel">
                    <div class="mock-newton-panel-head"><b>Result</b><small>Iterations</small></div>
                    <div class="mock-newton-result"><b>x₁</b> = 1.500000<br><b>x₂</b> = 1.416667<br><b>x₃</b> = 1.414216</div>
                    <div class="mock-newton-poly">
                        <b>Example</b>
                        <span>ax⁴ + bx³ + cx² + dx + e = 0</span>
                        <span>degree = 3 · x₀ = 1.5</span>
                    </div>
                </div>
            </div>
        </div>
        @break
    @case('linear')
        <div class="mock mock--eir">
            <div class="mock-chrome">
                <span class="mock-dots"><i></i><i></i><i></i></span>
                <span class="mock-url">linear-equation.local/solver</span>
                <span class="mock-chrome-badge">Linear Equation</span>
            </div>
            <div class="mock-eir">
                <div class="mock-eir-form">
                    <b>Linear Equation Solver</b>
                    <small>ax + by = c, dx + ey = f</small>
                    <div class="mock-eir-field">a = 2, b = 3, c = 8</div>
                    <div class="mock-eir-row"><span>d = 4</span><span>e = 1</span></div>
                    <div class="mock-eir-row"><span>f = 7</span><span>x, y = ?</span></div>
                    <span class="mock-btn">Solve</span>
                </div>
                <div class="mock-eir-result">
                    <div class="mock-eir-result-head"><b>Solution</b><small>2 variables</small></div>
                    <div class="mock-eir-table">
                        <div class="mock-eir-tr mock-eir-th"><span>Value</span><span>Answer</span></div>
                        <div class="mock-eir-tr"><span>x</span><b>1.30</b></div>
                        <div class="mock-eir-tr"><span>y</span><b>1.80</b></div>
                    </div>
                </div>
            </div>
        </div>
        @break
@endswitch
