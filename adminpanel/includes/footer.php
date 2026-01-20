<footer class="admin-footer">
    <div class="footer-left">
        © <?php echo date("Y"); ?> Quiz Competition Admin Panel
    </div>

    <div class="footer-right">
        Developed by <strong>Admin Team</strong>
    </div>
</footer>

<style>
    .admin-footer{
        margin-top:40px;
        padding:15px 25px;
        background:#fff;
        border-radius:15px;
        box-shadow:0 5px 15px rgba(0,0,0,0.06);
        display:flex;
        justify-content:space-between;
        align-items:center;
        font-size:14px;
        color:#555;
    }

    .footer-left{
        font-weight:500;
    }

    .footer-right strong{
        color:#6c4eff;
    }

    @media(max-width:768px){
        .admin-footer{
            flex-direction:column;
            gap:5px;
            text-align:center;
        }
    }
</style>
