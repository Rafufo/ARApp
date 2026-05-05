using System;
using System.Collections.Generic;

namespace App.Data
{
    [Serializable]
    public class HistoricalPhaseDto
    {
        public int id;
        public string title;
        public string slug;
        public string period_label;
        public int year_from;
        public int year_to;
        public string description;
        public string color;
        public int sort_order;
        public List<Model3DDto> models;
    }
}
