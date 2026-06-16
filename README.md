# Azani Internet Services Database Management System

A robust, automated Database Management System (DBMS) designed for **Azani Company** to streamline the administration of institutional internet service operations. The system handles client registration, tier-based billing, automated penalty enforcement, bandwidth upgrade tracking, and comprehensive operational reporting.

---

## 🚀 Key Features & Business Logic

The system is engineered around strict, automated business rules to ensure operational efficiency and financial accuracy:

* **Institutional Registration:** Streamlined onboarding of corporate and institutional clients, capturing registration fees, installation costs, and base service agreements.
* **Tiered Bandwidth Management:** Supports flexible service tiers. Includes automated logic to apply a **10% discount** whenever an institution opts for a bandwidth upgrade.
* **Automated Billing & Penalties:** 
    * Generates recurring monthly subscription invoices.
    * Applies a **15% surcharge** automatically to any outstanding balances after the month-end deadline.
* **Disconnection & Reconnection Workflow:**
    * Identifies accounts overdue past the **10th day of the subsequent month** and transitions their status to *Disconnected*.
    * Enforces a flat **KSh 1,000 reconnection fee** to restore service after a delinquency-driven blackout.
* **Reporting & Analytics:** Pre-configured views and queries to pull reports on payment defaulters and critical infrastructure maintenance requirements.

---

## 🛠️ System Architecture & Schema

The underlying database consists of relational entities optimized to track the lifecycle of an internet service subscription:

1. **Institutions / Clients:** Tracks corporate details, registration status, and baseline installation fees.
2. **Subscriptions / Service Tiers:** Maps clients to bandwidth allocations, managing upgrades and applying the 10% promotional discount.
3. **Billing & Transactions:** Logs monthly invoices, payment tracking, penalty computations (15% surcharge), and reconnection balances.
4. **Infrastructure Logs:** Monitors network distribution nodes to predict and plan hardware maintenance.

---

## 🖥️ Getting Started

### Prerequisites
* **Database Engine:** PostgreSQL (v14+) or MySQL (v8.0+)
* **Tools:** Command line CLI, pgAdmin, or DBeaver

### Installation & Setup

1. **Clone the Repository:**
```bash
   git clone [https://github.com/your-username/internet_services_by_azani.git](https://github.com/siombekimatia/internet_services_by_azani.git)
   cd internet_services_by_azani

# Initialize the Schema

For PostgreSQL
psql -U your_user -d azani_db -f schema.sql

# Seed Initial Reference Data

psql -U your_user -d azani_db -f seed.sql

# Usage & Automated Operations

The automated billing functions should be scheduled to run via cron-jobs or database event schedulers at the turn of every billing cycle.

1. Month-End Surcharge Trigger: Runs at midnight on the last day of the month to penalize open invoices (Applies a 15% surcharge to the overdue amount).

2. The 10th-Day Disconnection Sweep: Executed on the 11th of each month to change the service flags of non-paying entities.

#Key Queries Provided

The /queries directory includes ready-to-run scripts for:

1. Generating the Defaulters List for account managers.

2. Calculating the monthly Revenue vs. Loss reports.

3. Auditing bandwidth usage flags to identify nodes requiring immediate hardware upgrades.

Live Deployment
The administration dashboard and tracking interface associated with this database engine is deployed and accessible via Netlify:

# Deployment Handle: siombekimatia

 Live Link : https://siombe-kimatia.netlify.app


# Contributing
1. Fork the project repository.

2. Create your feature branch (git checkout -b feature/AmazingFeature).

3. Commit your changes (git commit -m 'Add some AmazingFeature').

3. Push to the branch (git push origin feature/AmazingFeature).

4. Open a Pull Request.

#License

This project is proprietary and confidential. Authorized for internal use by Azani Company and development partners only.