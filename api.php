<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>.NET API - Complete Project</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .header {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            margin-bottom: 20px;
            text-align: center;
        }

        .header h1 {
            color: #333;
            margin-bottom: 10px;
        }

        .header p {
            color: #666;
        }

        .tabs {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }

        .tab-btn {
            background: white;
            color: #667eea;
            border: none;
            padding: 15px 30px;
            font-size: 16px;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s;
            font-weight: 600;
            flex: 1;
        }

        .tab-btn.active {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
        }

        .tab-content {
            display: none;
            background: white;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
        }

        .tab-content.active {
            display: block;
            animation: fadeIn 0.3s ease-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .demo-section {
            text-align: center;
            margin-bottom: 30px;
        }

        .demo-section h2 {
            color: #333;
            margin-bottom: 20px;
        }

        .endpoint {
            margin: 20px 0;
            padding: 15px;
            background: #f0f0f0;
            border-radius: 6px;
            font-family: 'Courier New', monospace;
            color: #555;
            font-size: 14px;
        }

        button.api-btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 15px 30px;
            font-size: 16px;
            border-radius: 8px;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
            font-weight: 600;
        }

        button.api-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
        }

        button.api-btn:active {
            transform: translateY(0);
        }

        button.api-btn:disabled {
            background: #ccc;
            cursor: not-allowed;
            transform: none;
        }

        .response {
            margin-top: 30px;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 8px;
            border-left: 4px solid #667eea;
            display: none;
        }

        .response.show {
            display: block;
            animation: slideIn 0.3s ease-out;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .response h3 {
            color: #667eea;
            margin-bottom: 10px;
            font-size: 18px;
        }

        .response pre {
            background: white;
            padding: 15px;
            border-radius: 6px;
            text-align: left;
            overflow-x: auto;
            color: #333;
            font-size: 14px;
        }

        .response.error {
            border-left-color: #e74c3c;
        }

        .response.error h3 {
            color: #e74c3c;
        }

        .code-section {
            margin-bottom: 30px;
        }

        .code-section h3 {
            color: #333;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid #667eea;
        }

        .code-section h4 {
            color: #555;
            margin: 20px 0 10px 0;
            font-size: 16px;
        }

        .code-block {
            background: #282c34;
            color: #abb2bf;
            padding: 20px;
            border-radius: 8px;
            overflow-x: auto;
            font-family: 'Courier New', monospace;
            font-size: 14px;
            line-height: 1.6;
            position: relative;
        }

        .copy-btn {
            position: absolute;
            top: 10px;
            right: 10px;
            background: #667eea;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 12px;
            transition: background 0.3s;
        }

        .copy-btn:hover {
            background: #764ba2;
        }

        .copy-btn.copied {
            background: #27ae60;
        }

        .instructions {
            background: #e8f4f8;
            border-left: 4px solid #3498db;
            padding: 20px;
            border-radius: 6px;
            margin: 20px 0;
        }

        .instructions h4 {
            color: #3498db;
            margin-bottom: 10px;
        }

        .instructions ol {
            margin-left: 20px;
        }

        .instructions li {
            margin: 8px 0;
            color: #555;
        }

        .loading {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            border-top-color: white;
            animation: spin 1s ease-in-out infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        .mode-switch {
            background: #fff3cd;
            border: 1px solid #ffc107;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .mode-switch label {
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            color: #856404;
            font-weight: 600;
        }

        .mode-switch input[type="checkbox"] {
            width: 20px;
            height: 20px;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🚀 .NET Web API - Complete Project</h1>
            <p>All-in-one file: Frontend demo + Backend code</p>
        </div>

        <div class="tabs">
            <button class="tab-btn active" onclick="switchTab('demo')">Live Demo</button>
            <button class="tab-btn" onclick="switchTab('backend')">Backend Code</button>
            <button class="tab-btn" onclick="switchTab('instructions')">Setup Instructions</button>
        </div>

        <!-- Demo Tab -->
        <div id="demo-tab" class="tab-content active">
            <div class="demo-section">
                <h2>API Demo</h2>
                
                <div class="mode-switch">
                    <label>
                        <input type="checkbox" id="mockMode" checked onchange="toggleMode()">
                        Use Mock API (for testing without backend)
                    </label>
                </div>

                <div class="endpoint">
                    <strong>GET</strong> <span id="apiUrl">http://localhost:5000/api/hello</span>
                </div>

                <button class="api-btn" id="fetchBtn" onclick="fetchMessage()">
                    Call API
                </button>

                <div id="response" class="response">
                    <h3>Response:</h3>
                    <pre id="responseData"></pre>
                </div>
            </div>
        </div>

        <!-- Backend Code Tab -->
        <div id="backend-tab" class="tab-content">
            <div class="code-section">
                <h3>📁 Backend Files</h3>

                <h4>1. HelloController.cs</h4>
                <div class="code-block">
                    <button class="copy-btn" onclick="copyCode(this, 'controller')">Copy</button>
                    <pre id="controller">using Microsoft.AspNetCore.Mvc;

namespace HelloApi.Controllers
{
    [ApiController]
    [Route("api")]
    public class HelloController : ControllerBase
    {
        [HttpGet("hello")]
        public IActionResult GetHello()
        {
            return Ok(new { message = "Hello from .NET API" });
        }
    }
}</pre>
                </div>

                <h4>2. Program.cs</h4>
                <div class="code-block">
                    <button class="copy-btn" onclick="copyCode(this, 'program')">Copy</button>
                    <pre id="program">var builder = WebApplication.CreateBuilder(args);

// Add services to the container
builder.Services.AddControllers();
builder.Services.AddEndpointsApiExplorer();
builder.Services.AddSwaggerGen();

// Add CORS policy to allow frontend access
builder.Services.AddCors(options =>
{
    options.AddPolicy("AllowAll",
        policy =>
        {
            policy.AllowAnyOrigin()
                  .AllowAnyMethod()
                  .AllowAnyHeader();
        });
});

var app = builder.Build();

// Configure the HTTP request pipeline
if (app.Environment.IsDevelopment())
{
    app.UseSwagger();
    app.UseSwaggerUI();
}

app.UseCors("AllowAll");
app.UseAuthorization();
app.MapControllers();

app.Run();</pre>
                </div>

                <h4>3. HelloApi.csproj</h4>
                <div class="code-block">
                    <button class="copy-btn" onclick="copyCode(this, 'csproj')">Copy</button>
                    <pre id="csproj">&lt;Project Sdk="Microsoft.NET.Sdk.Web"&gt;

  &lt;PropertyGroup&gt;
    &lt;TargetFramework&gt;net8.0&lt;/TargetFramework&gt;
    &lt;Nullable&gt;enable&lt;/Nullable&gt;
    &lt;ImplicitUsings&gt;enable&lt;/ImplicitUsings&gt;
  &lt;/PropertyGroup&gt;

  &lt;ItemGroup&gt;
    &lt;PackageReference Include="Swashbuckle.AspNetCore" Version="6.5.0" /&gt;
  &lt;/ItemGroup&gt;

&lt;/Project&gt;</pre>
                </div>
            </div>
        </div>

        <!-- Instructions Tab -->
        <div id="instructions-tab" class="tab-content">
            <div class="instructions">
                <h4>🎯 Quick Start Guide</h4>
                <ol>
                    <li><strong>Prerequisites:</strong> Install .NET 8.0 SDK from <a href="https://dotnet.microsoft.com/download" target="_blank">dotnet.microsoft.com</a></li>
                    <li><strong>Create Project:</strong>
                        <ul>
                            <li>Create a new folder for your project</li>
                            <li>Copy the three files from the "Backend Code" tab</li>
                            <li>Save them as: <code>HelloController.cs</code>, <code>Program.cs</code>, and <code>HelloApi.csproj</code></li>
                        </ul>
                    </li>
                    <li><strong>Run the API:</strong>
                        <ul>
                            <li>Open terminal in the project folder</li>
                            <li>Run: <code>dotnet restore</code></li>
                            <li>Run: <code>dotnet run</code></li>
                        </ul>
                    </li>
                    <li><strong>Test the API:</strong>
                        <ul>
                            <li>Uncheck "Use Mock API" in the Demo tab</li>
                            <li>Click "Call API" to test the real backend</li>
                            <li>Or visit: <code>http://localhost:5000/api/hello</code> in your browser</li>
                        </ul>
                    </li>
                </ol>
            </div>

            <div class="code-section">
                <h3>📋 Terminal Commands</h3>
                <div class="code-block">
                    <button class="copy-btn" onclick="copyCode(this, 'commands')">Copy</button>
                    <pre id="commands"># Navigate to your project directory
cd YourProjectFolder

# Restore dependencies
dotnet restore

# Run the API
dotnet run

# The API will start on http://localhost:5000
# Test with: curl http://localhost:5000/api/hello</pre>
                </div>
            </div>

            <div class="code-section">
                <h3>🔧 Project Structure</h3>
                <div class="code-block">
<pre>YourProjectFolder/
├── HelloController.cs    # API Controller with /api/hello endpoint
├── Program.cs           # Application startup and configuration
└── HelloApi.csproj      # Project file with dependencies</pre>
                </div>
            </div>

            <div class="code-section">
                <h3>🌐 Available Endpoints</h3>
                <div class="code-block">
<pre>GET /api/hello
Response: { "message": "Hello from .NET API" }

GET /swagger (in development mode)
Interactive API documentation</pre>
                </div>
            </div>

            <div class="instructions">
                <h4>⚠️ Troubleshooting</h4>
                <ul>
                    <li><strong>Port already in use:</strong> Run with custom port: <code>dotnet run --urls "http://localhost:5001"</code></li>
                    <li><strong>CORS errors:</strong> Make sure the CORS policy is configured in Program.cs</li>
                    <li><strong>.NET not found:</strong> Install .NET SDK from Microsoft's website</li>
                </ul>
            </div>
        </div>
    </div>

    <script>
        const REAL_API_URL = 'http://localhost:5000/api/hello';
        let useMockMode = true;

        function switchTab(tabName) {
            // Hide all tabs
            document.querySelectorAll('.tab-content').forEach(tab => {
                tab.classList.remove('active');
            });
            document.querySelectorAll('.tab-btn').forEach(btn => {
                btn.classList.remove('active');
            });

            // Show selected tab
            document.getElementById(tabName + '-tab').classList.add('active');
            event.target.classList.add('active');
        }

        function toggleMode() {
            useMockMode = document.getElementById('mockMode').checked;
            const apiUrlElement = document.getElementById('apiUrl');
            if (useMockMode) {
                apiUrlElement.textContent = 'Mock API (simulated)';
            } else {
                apiUrlElement.textContent = REAL_API_URL;
            }
        }

        async function fetchMessage() {
            const btn = document.getElementById('fetchBtn');
            const responseDiv = document.getElementById('response');
            const responseData = document.getElementById('responseData');

            // Disable button and show loading
            btn.disabled = true;
            btn.innerHTML = '<span class="loading"></span>';
            responseDiv.classList.remove('show', 'error');

            try {
                if (useMockMode) {
                    // Simulate API call with mock data
                    await new Promise(resolve => setTimeout(resolve, 500));
                    const data = { message: "Hello from .NET API" };
                    
                    responseData.textContent = JSON.stringify(data, null, 2);
                    responseDiv.classList.remove('error');
                    responseDiv.classList.add('show');
                } else {
                    // Real API call
                    const response = await fetch(REAL_API_URL);
                    
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    
                    const data = await response.json();
                    
                    responseData.textContent = JSON.stringify(data, null, 2);
                    responseDiv.classList.remove('error');
                    responseDiv.classList.add('show');
                }
                
            } catch (error) {
                responseData.textContent = `Error: ${error.message}\n\nMake sure:\n1. The .NET API is running (use "dotnet run" in your project folder)\n2. The API is accessible at ${REAL_API_URL}\n3. CORS is properly configured`;
                responseDiv.classList.add('error', 'show');
            } finally {
                btn.disabled = false;
                btn.innerHTML = 'Call API';
            }
        }

        function copyCode(button, elementId) {
            const codeElement = document.getElementById(elementId);
            const textArea = document.createElement('textarea');
            textArea.value = codeElement.textContent;
            document.body.appendChild(textArea);
            textArea.select();
            document.execCommand('copy');
            document.body.removeChild(textArea);

            // Update button text
            const originalText = button.textContent;
            button.textContent = 'Copied!';
            button.classList.add('copied');
            
            setTimeout(() => {
                button.textContent = originalText;
                button.classList.remove('copied');
            }, 2000);
        }

        // Initialize
        toggleMode();
    </script>
</body>
</html>