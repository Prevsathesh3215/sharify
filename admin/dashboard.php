<?php
include("auth.php");
requireAdminLogin();
include("../config/db.php");
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard - Sharify</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=Bitcount+Prop+Single+Ink:wght,SZP1,SZP2@100..900,62,8&display=swap"
    rel="stylesheet">

  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

  <style>
    body {
      font-family: "Bitcount Prop Single Ink", sans-serif;
      background-color: #212529;
      color: white;
      min-height: 100vh;
    }

    * {
      color: white !important;
    }

    .navbar {
      background-color: #2d3748 !important;
      border-bottom: 1px solid #4a5568;
      box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .navbar-brand {
      font-size: 1.5rem;
      font-weight: 700;
    }

    .btn-dark {
      background-color: #4a5568;
      border-color: #718096;
      color: white;
    }

    .btn-dark:hover {
      background-color: #718096;
      border-color: #a0aec0;
      color: white;
    }

    .btn-danger {
      background-color: #e53e3e;
      border-color: #e53e3e;
    }

    .btn-danger:hover {
      background-color: #c53030;
      border-color: #c53030;
    }

    .card {
      background-color: #2d3748;
      border: 1px solid #4a5568;
      border-radius: 12px;
      box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }

    .card-header {
      background-color: #4a5568;
      border-bottom: 1px solid #718096;
      border-radius: 12px 12px 0 0 !important;
    }

    .stats-card {
      background: linear-gradient(135deg, #4a5568 0%, #2d3748 100%);
      border: none;
      border-radius: 16px;
      transition: transform 0.2s ease-in-out;
    }

    .stats-card:hover {
      transform: translateY(-2px);
    }

    .stats-icon {
      width: 60px;
      height: 60px;
      border-radius: 12px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 24px;
    }

    .chart-container {
      background-color: #2d3748;
      border-radius: 16px;
      padding: 2rem;
      overflow: hidden;
      border: 1px solid #4a5568;
      box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
      position: relative;
      min-height: 500px;
    }

    #chart {
      max-height: 350px !important;
      max-width: 100% !important;
    }

    .welcome-section {
      background: linear-gradient(135deg, #4a5568 0%, #2d3748 100%);
      border-radius: 16px;
      padding: 2rem;
      margin-bottom: 2rem;
      border: 1px solid #4a5568;
    }

    .admin-avatar {
      width: 80px;
      height: 80px;
      background: linear-gradient(135deg, #e53e3e, #c53030);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 32px;
      color: white;
      margin-right: 1rem;
    }

    .sidebar {
      background-color: #2d3748;
      border-radius: 16px;
      padding: 1.5rem;
      border: 1px solid #4a5568;
      height: fit-content;
    }

    .sidebar-item {
      padding: 0.75rem 1rem;
      border-radius: 8px;
      margin-bottom: 0.5rem;
      transition: background-color 0.2s ease;
      cursor: pointer;
      border: none;
      background: none;
      color: white;
      width: 100%;
      text-align: left;
    }

    .sidebar-item:hover {
      background-color: #4a5568;
    }

    .sidebar-item.active {
      background-color: #e53e3e;
    }

    .platform-badge {
      padding: 0.5rem 1rem;
      border-radius: 20px;
      font-size: 0.875rem;
      font-weight: 600;
      margin: 0.25rem;
      display: inline-block;
    }

    .facebook-badge {
      background-color: #1877f2;
    }

    .twitter-badge {
      background-color: #1da1f2;
    }

    .whatsapp-badge {
      background-color: #25d366;
    }

    .telegram-badge {
      background-color: #0088cc;
    }

    .email-badge {
      background-color: #6c757d;
    }

    .main-content {
      background-color: transparent;
    }
  </style>
</head>

<body>
  <nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid">
      <a class="navbar-brand" href="../public/index.php">
        <i class="fas fa-share-alt me-2"></i>Sharify Admin
      </a>
      <div class="navbar-nav ms-auto">
        <a href="../public/index.php" class="btn btn-dark me-2">
          <i class="fas fa-home me-1"></i>View Site
        </a>
        <a href="logout.php" class="btn btn-danger">
          <i class="fas fa-sign-out-alt me-1"></i>Logout
        </a>
      </div>
    </div>
  </nav>

  <div class="container-fluid py-4">
    <div class="welcome-section">
      <div class="d-flex align-items-center">
        <div class="admin-avatar">
          <i class="fas fa-user-shield"></i>
        </div>
        <div>
          <h2 class="mb-1">Welcome back, Admin!</h2>
          <p class="mb-0 text-muted">Here's what's happening with your social sharing platform</p>
        </div>
      </div>
    </div>

    <div class="row">
      <div class="col-md-3 mb-4">
        <div class="sidebar">
          <h5 class="mb-3"><i class="fas fa-chart-line me-2"></i>Analytics</h5>
          <button class="sidebar-item active" onclick="showSection('overview')">
            <i class="fas fa-tachometer-alt me-2"></i>Overview
          </button>
          <button class="sidebar-item" onclick="showSection('platforms')">
            <i class="fas fa-share-alt me-2"></i>Platform Stats
          </button>
        </div>
      </div>

      <div class="col-md-9">
        <div class="main-content">
          <div id="overview-section">

            <div class="chart-container">
              <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="mb-0"><i class="fas fa-chart-pie me-2"></i>Social Sharing Analytics</h4>
                <div class="btn-group" role="group">
                  <button type="button" class="btn btn-sm btn-dark active" onclick="switchChartType('doughnut')">
                    <i class="fas fa-chart-pie me-1"></i>Pie
                  </button>
                  <button type="button" class="btn btn-sm btn-dark" onclick="switchChartType('bar')">
                    <i class="fas fa-chart-bar me-1"></i>Bar
                  </button>
                </div>
              </div>
              
              <div class="row mb-4">
                <div class="col-md-6">
                  <div class="d-flex align-items-center">
                    <label class="form-label text-white me-2 mb-0">From:</label>
                    <input type="date" id="dateFrom" class="form-control bg-dark text-white border-secondary" style="width: auto;">
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="d-flex align-items-center">
                    <label class="form-label text-white me-2 mb-0">To:</label>
                    <input type="date" id="dateTo" class="form-control bg-dark text-white border-secondary" style="width: auto;">
                    <button class="btn btn-primary btn-sm ms-2" onclick="applyDateFilter()">
                      <i class="fas fa-filter me-1"></i>Filter
                    </button>
                    <button class="btn btn-secondary btn-sm ms-1" onclick="clearDateFilter()">
                      <i class="fas fa-times me-1"></i>Clear
                    </button>
                  </div>
                </div>
              </div>
              
              <div style="position: relative; height: 400px; width: 100%; padding: 20px;">
                <canvas id="chart"></canvas>
              </div>
            </div>
          </div>

          <div id="platforms-section" style="display: none;">
            <div class="card">
              <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-share-alt me-2"></i>Platform Performance</h5>
              </div>
              <div class="card-body">
                <div id="platform-stats"></div>
              </div>
            </div>
          </div>

        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    let chart = null;
    let chartData = null;
    let currentChartType = 'doughnut';
    let currentDateFrom = '';
    let currentDateTo = '';

    function loadStats(dateFrom = '', dateTo = '') {
      console.log('loadStats called with:', { dateFrom, dateTo });
      
      let url = "stats.php";
      const params = new URLSearchParams();
      
      if (dateFrom) params.append('dateFrom', dateFrom);
      if (dateTo) params.append('dateTo', dateTo);
      
      if (params.toString()) {
        url += '?' + params.toString();
      }
      
      console.log('Fetching URL:', url);

      fetch(url)
      .then(res => {
        if (!res.ok) {
          throw new Error('Network response was not ok');
        }
        return res.json();
      })
      .then(data => {
        console.log('Stats data received:', data);

        chartData = data;
        currentDateFrom = data.dateFrom || '';
        currentDateTo = data.dateTo || '';

        createChart(data, currentChartType);
        updatePlatformStats(data);
      })
      .catch(error => {
        console.error('Error loading stats:', error);

        if (chart) {
          chart.destroy();
        }

        document.getElementById('chart').style.display = 'none';
        
        let errorDiv = document.getElementById('error-message');
        if (!errorDiv) {
          errorDiv = document.createElement('div');
          errorDiv.id = 'error-message';
          errorDiv.className = 'text-center py-5';
          errorDiv.innerHTML = `
            <i class="fas fa-exclamation-triangle fa-3x text-warning mb-3"></i>
            <h4 class="text-warning">Error Loading Data</h4>
            <p class="text-muted">Unable to load analytics data. Please try again.</p>
            <button class="btn btn-primary" onclick="loadStats()">Retry</button>
          `;
          document.querySelector('.chart-container').appendChild(errorDiv);
        }
      });
    }

    function createChart(data, type) {
      console.log('createChart called with:', { data, type });
      
      if (chart) {
        console.log('Destroying existing chart');
        chart.destroy();
      }

      if (!data.platforms || data.platforms.length === 0 || data.counts.every(count => count === 0)) {
        document.getElementById('chart').style.display = 'none';
        
        let noDataDiv = document.getElementById('no-data-message');
        if (!noDataDiv) {
          noDataDiv = document.createElement('div');
          noDataDiv.id = 'no-data-message';
          noDataDiv.className = 'text-center py-5';
          noDataDiv.innerHTML = `
            <i class="fas fa-chart-pie fa-3x text-muted mb-3"></i>
            <h4 class="text-muted">No Data Yet</h4>
            <p class="text-muted">Start sharing content to see analytics here!</p>
            <a href="../public/index.php" class="btn btn-primary">Go to Main Site</a>
          `;
          document.querySelector('.chart-container').appendChild(noDataDiv);
        }
        return;
      }

      document.getElementById('chart').style.display = 'block';
      
      const errorDiv = document.getElementById('error-message');
      if (errorDiv) errorDiv.remove();
      
      const noDataDiv = document.getElementById('no-data-message');
      if (noDataDiv) noDataDiv.remove();

      const ctx = document.getElementById('chart').getContext('2d');
      const colors = ['#1877f2', '#1da1f2', '#25d366', '#0088cc', '#6c757d'];

      const chartConfig = {
        data: {
          labels: data.platforms.map(platform => platform.charAt(0).toUpperCase() + platform.slice(1)),
          datasets: [{
            data: data.counts,
            backgroundColor: colors,
            borderColor: '#2d3748',
            borderWidth: 2,
            hoverOffset: 4
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: {
            legend: {
              position: 'bottom',
              labels: {
                color: 'white',
                font: {
                  family: 'Arial, sans-serif',
                  size: 12
                },
                padding: 20,
                usePointStyle: true,
                pointStyle: 'circle'
              }
            },
            tooltip: {
              backgroundColor: '#2d3748',
              titleColor: 'white',
              bodyColor: 'white',
              borderColor: '#4a5568',
              borderWidth: 1,
              cornerRadius: 8
            }
          }
        }
      };

      if (type === 'doughnut') {
        chartConfig.type = 'doughnut';
        chartConfig.options.cutout = '60%';
        chartConfig.options.elements = {
          arc: {
            borderWidth: 2
          }
        };
      } else if (type === 'bar') {
        chartConfig.type = 'bar';
        chartConfig.options.scales = {
          y: {
            beginAtZero: true,
            ticks: {
              color: 'white'
            },
            grid: {
              color: '#4a5568'
            }
          },
          x: {
            ticks: {
              color: 'white'
            },
            grid: {
              color: '#4a5568'
            }
          }
        };
      }

      chart = new Chart(ctx, chartConfig);
    }

    function switchChartType(type) {
      currentChartType = type;

      document.querySelectorAll('.btn-group .btn').forEach(btn => btn.classList.remove('active'));
      event.target.classList.add('active');

      if (chartData) {
        createChart(chartData, type);
      }
    }

    function updatePlatformStats(data) {
      const container = document.getElementById('platform-stats');
      
      if (!data.platforms || data.platforms.length === 0 || data.counts.every(count => count === 0)) {
        container.innerHTML = `
          <div class="text-center py-4">
            <i class="fas fa-share-alt fa-2x text-muted mb-3"></i>
            <h5 class="text-muted">No Platform Data Yet</h5>
            <p class="text-muted">Platform statistics will appear here once users start sharing content.</p>
          </div>
        `;
        return;
      }

      let html = '';
      data.platforms.forEach((platform, index) => {
        const count = data.counts[index];
        const percentage = ((count / data.counts.reduce((sum, c) => sum + c, 0)) * 100).toFixed(1);

        html += `
          <div class="row mb-3">
            <div class="col-md-6">
              <span class="platform-badge ${platform}-badge">
                <i class="fab fa-${platform === 'facebook' ? 'facebook-f' : platform} me-1"></i>
                ${platform.charAt(0).toUpperCase() + platform.slice(1)}
              </span>
            </div>
            <div class="col-md-3">
              <strong>${count}</strong> shares
            </div>
            <div class="col-md-3">
              <div class="progress" style="height: 8px;">
                <div class="progress-bar" role="progressbar" style="width: ${percentage}%; background-color: ${getPlatformColor(platform)}"></div>
              </div>
              <small class="text-muted">${percentage}%</small>
            </div>
          </div>
        `;
      });

      container.innerHTML = html;
    }

    function getPlatformColor(platform) {
      const colors = {
        'facebook': '#1877f2',
        'twitter': '#1da1f2',
        'whatsapp': '#25d366',
        'telegram': '#0088cc',
        'email': '#6c757d'
      };
      return colors[platform] || '#6c757d';
    }

    function showSection(section) {
      document.getElementById('overview-section').style.display = 'none';
      document.getElementById('platforms-section').style.display = 'none';

      document.getElementById(section + '-section').style.display = 'block';

      document.querySelectorAll('.sidebar-item').forEach(item => item.classList.remove('active'));
      event.target.classList.add('active');
    }

    function applyDateFilter() {
      const dateFrom = document.getElementById('dateFrom').value;
      const dateTo = document.getElementById('dateTo').value;
      
      if (!dateFrom && !dateTo) {
        alert('Please select at least one date');
        return;
      }
      
      if (dateFrom && dateTo && dateFrom > dateTo) {
        alert('Start date cannot be after end date');
        return;
      }
      
      loadStats(dateFrom, dateTo);
    }

    function clearDateFilter() {
      document.getElementById('dateFrom').value = '';
      document.getElementById('dateTo').value = '';
      loadStats();
    }

    document.addEventListener('DOMContentLoaded', function() {
      console.log('DOM loaded, starting dashboard initialization...');
      
      const chartElement = document.getElementById('chart');
      console.log('Chart element found:', chartElement);
      
      const containerElement = document.querySelector('.chart-container');
      console.log('Container element found:', containerElement);
      
      console.log('Starting loadStats...');
      loadStats();
      
      const today = new Date().toISOString().split('T')[0];
      document.getElementById('dateTo').setAttribute('max', today);
      document.getElementById('dateFrom').setAttribute('max', today);
      
      console.log('Dashboard initialization complete');
    });

  </script>
</body>

</html>