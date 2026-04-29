<style>
    table {
        border-collapse: collapse;
        width: 100%;
    }

    .required::after {
        content: "*";
        color: red;
    }
</style>


<table>
    <tr>
        <td>
            <?php echo "Case Number: C-" . date('Ymd') . '<br>'; ?>
        </td>
        <td>
            Case Status: Case Created
        </td>
    </tr>

    <tr>
        <td>
            <label for="RC"> Repeated Case#: </label>
            <input type="text" id="RC" name="RC">
        </td>
        <td>
            <?php echo "Creation Time: " . date('d-M-Y'); ?>
        </td>
    </tr>

    <tr>
        <td>
            <label for="Attachment">Attachment: </label>
            <input type="file" id="Attachment" name="Attachment">
        </td>
        <td>

        </td>
    </tr>

    <tr>
        <td>
            <label class="required" for="RD"> Received Date: </label>
            <input type="date" id="RD" name="RD">
        </td>
        <td>

        </td>
    </tr>


    <tr>
        <td>
            <label for="ED"> Extended Reply Date: </label>
            <input type="date" id="ED" name="ED">
            <input type="file" id="EDF" name="EDF">
        </td>
        <td>

        </td>
    </tr>

</table>

<hr>

<table>
    <tr>
        <td>
            <label for="AD"> Acknowledged Date: </label>
            <input type="date" id="AD" name="AD">
        </td>
    </tr>
    <tr>
        <td>
            <input type="file" id="ADF" name="ADF">
        </td>
    </tr>
</table>

<hr>

<table>
    <tr>
        <td>
            <label for="FD"> Final Reply Date: </label>
            <input type="date" id="FD" name="FD">
        </td>
    </tr>
    <tr>
        <td>
            <input type="file" id="FDF" name="FDF">
        </td>
    </tr>

    <tr>
        <td>
            <label class="required" for="Nature">Nature of Service Requests: </label>
            <select name="Nature" id="Nature">
                <option selected disabled>All</option>
                <option value="study">Feasibility Study</option>
                <option value="RAE">RAE bid</option>
                <option value="SRJ">Special Request Jobs</option>
                <option value="NElse">Other (Please specify in "Remark")</option>
            </select>
        </td>
        <td>
            <label for="Channel">Channel of Service Requests: </label>
            <select name="Channel" id="Channel">
                <option selected disabled>All</option>
                <option value="Le">Letter</option>
                <option value="Me">Memo</option>
                <option value="Em">Email</option>
                <option value="Ma">Mail</option>
                <option value="Fx">Fax</option>
                <option value="Ve">Verbal</option>
                <option value="CEles">Other (Please specify in "Remark")</option>
            </select>
        </td>
    </tr>

    <td>
        <label class="required" for="subject"> Subject: </label>
        <textarea id="subject" name="subject" rows="3" cols="50"> </textarea>
    </td>
    </tr>

    <tr>
        <td>
            <label for="customer"> Name of Customer: </label>
            <input type="text" id="customer" name="customer" size="50">
        </td>
    </tr>

    <tr>
        <td>
            Division/SBU/Support Unit: SRU
        </td>
    </tr>

    <tr>
        <td>
            <label for="reference"> File Reference: </label>
            <input type="text" id="reference" name="reference" size="50">
        </td>
    </tr>

    <tr>
        <td>
            Subject Officer:
        </td>
        <td>
            Post: CE Name: Patrick Yeung
        </td>
    </tr>

    <tr>
        <td>
            <label for="remark"> Remark: </label>
            <textarea id="remark" name="remark" rows="3" cols="50"> </textarea>
        </td>
    </tr>
    <tr>
        <td>
            <input class="buyBtn" type="submit" value="create">
        </td>
    </tr>
</table>