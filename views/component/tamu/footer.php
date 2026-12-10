<!-- FOOTER -->
<footer class="main-footer footer-osis">
    <div class="footer-osis-left">
        <strong>
            Copyright &copy; <?= date('Y'); ?>
            <span>E-Voting OSIS Nurul</span>
        </strong>
    </div>

    <div class="footer-osis-right">
        Sistem Informasi Pemilihan OSIS
    </div>
</footer>

<style>
.main-footer.footer-osis {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 12px;
    margin: 35px 0 0;
    padding: 18px 25px;
    border-top: 3px solid #089bd0;
    background: #fff;
    color: #64748b;
    font: 13px/1.7 Arial, Helvetica, sans-serif;
}

.footer-osis-left {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 6px;
}

.footer-osis strong {
    color: #475569;
    font-weight: 600;
}

.footer-osis strong span {
    color: #0284c7;
}

.footer-osis-right {
    color: #64748b;
    text-align: right;
}

@media (max-width: 600px) {
    .main-footer.footer-osis {
        align-items: flex-start;
        flex-direction: column;
        padding: 16px;
    }

    .footer-osis-right {
        text-align: left;
    }
}
</style>
<!-- END FOOTER -->